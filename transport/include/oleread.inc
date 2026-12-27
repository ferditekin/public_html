<?php

declare(strict_types=1);

define('NUM_BIG_BLOCK_DEPOT_BLOCKS_POS', 0x2c);
define('SMALL_BLOCK_DEPOT_BLOCK_POS', 0x3c);
define('ROOT_START_BLOCK_POS', 0x30);
define('BIG_BLOCK_SIZE', 0x200);
define('SMALL_BLOCK_SIZE', 0x40);
define('EXTENSION_BLOCK_POS', 0x44);
define('NUM_EXTENSION_BLOCK_POS', 0x48);
define('PROPERTY_STORAGE_BLOCK_SIZE', 0x80);
define('BIG_BLOCK_DEPOT_BLOCKS_POS', 0x4c);
define('SMALL_BLOCK_THRESHOLD', 0x1000);

// Property storage offsets
define('SIZE_OF_NAME_POS', 0x40);
define('TYPE_POS', 0x42);
define('START_BLOCK_POS', 0x74);
define('SIZE_POS', 0x78);
define('IDENTIFIER_OLE', pack('CCCCCCCC', 0xd0, 0xcf, 0x11, 0xe0, 0xa1, 0xb1, 0x1a, 0xe1));

function GetInt4d(string $data, int $pos): int
{
    $unpacked = unpack('l', substr($data, $pos, 4));
    return $unpacked !== false ? (int) $unpacked[1] : 0;
}

class OLERead
{
    public string $data = '';
    public int $error = 0;
    public int $numBigBlockDepotBlocks = 0;
    public int $sbdStartBlock = 0;
    public int $rootStartBlock = 0;
    public int $extensionBlock = 0;
    public int $numExtensionBlocks = 0;
    public array $bigBlockChain = [];
    public array $smallBlockChain = [];
    public string $entry = '';
    public array $props = [];
    public ?int $wrkbook = null;
    public ?int $rootentry = null;

    public function __construct()
    {
    }

    public function read(string $sFileName): bool
    {
        if (!is_readable($sFileName)) {
            $this->error = 1;
            return false;
        }

        $contents = @file_get_contents($sFileName);
        if ($contents === false || $contents === '') {
            $this->error = 1;
            return false;
        }

        $this->data = $contents;

        if (substr($this->data, 0, 8) !== IDENTIFIER_OLE) {
            $this->error = 1;
            return false;
        }

        $this->numBigBlockDepotBlocks = GetInt4d($this->data, NUM_BIG_BLOCK_DEPOT_BLOCKS_POS);
        $this->sbdStartBlock = GetInt4d($this->data, SMALL_BLOCK_DEPOT_BLOCK_POS);
        $this->rootStartBlock = GetInt4d($this->data, ROOT_START_BLOCK_POS);
        $this->extensionBlock = GetInt4d($this->data, EXTENSION_BLOCK_POS);
        $this->numExtensionBlocks = GetInt4d($this->data, NUM_EXTENSION_BLOCK_POS);

        $bigBlockDepotBlocks = [];
        $pos = BIG_BLOCK_DEPOT_BLOCKS_POS;
        $bbdBlocks = $this->numBigBlockDepotBlocks;

        if ($this->numExtensionBlocks !== 0) {
            $bbdBlocks = intdiv(BIG_BLOCK_SIZE - BIG_BLOCK_DEPOT_BLOCKS_POS, 4);
        }

        for ($i = 0; $i < $bbdBlocks; $i++) {
            $bigBlockDepotBlocks[$i] = GetInt4d($this->data, $pos);
            $pos += 4;
        }

        for ($j = 0; $j < $this->numExtensionBlocks; $j++) {
            $pos = ($this->extensionBlock + 1) * BIG_BLOCK_SIZE;
            $blocksToRead = min($this->numBigBlockDepotBlocks - $bbdBlocks, intdiv(BIG_BLOCK_SIZE, 4) - 1);

            for ($i = $bbdBlocks; $i < $bbdBlocks + $blocksToRead; $i++) {
                $bigBlockDepotBlocks[$i] = GetInt4d($this->data, $pos);
                $pos += 4;
            }

            $bbdBlocks += $blocksToRead;
            if ($bbdBlocks < $this->numBigBlockDepotBlocks) {
                $this->extensionBlock = GetInt4d($this->data, $pos);
            }
        }

        // readBigBlockDepot
        $index = 0;
        $this->bigBlockChain = [];

        for ($i = 0; $i < $this->numBigBlockDepotBlocks; $i++) {
            $pos = ($bigBlockDepotBlocks[$i] + 1) * BIG_BLOCK_SIZE;
            for ($j = 0; $j < intdiv(BIG_BLOCK_SIZE, 4); $j++) {
                $this->bigBlockChain[$index] = GetInt4d($this->data, $pos);
                $pos += 4;
                $index++;
            }
        }

        // readSmallBlockDepot
        $index = 0;
        $sbdBlock = $this->sbdStartBlock;
        $this->smallBlockChain = [];

        while ($sbdBlock !== -2 && isset($this->bigBlockChain[$sbdBlock])) {
            $pos = ($sbdBlock + 1) * BIG_BLOCK_SIZE;

            for ($j = 0; $j < intdiv(BIG_BLOCK_SIZE, 4); $j++) {
                $this->smallBlockChain[$index] = GetInt4d($this->data, $pos);
                $pos += 4;
                $index++;
            }

            $sbdBlock = $this->bigBlockChain[$sbdBlock];
        }

        // readData(rootStartBlock)
        $this->entry = $this->__readData($this->rootStartBlock);
        $this->__readPropertySets();

        return true;
    }

    private function __readData(int $bl): string
    {
        $block = $bl;
        $data = '';

        while ($block !== -2 && isset($this->bigBlockChain[$block])) {
            $pos = ($block + 1) * BIG_BLOCK_SIZE;
            $data .= substr($this->data, $pos, BIG_BLOCK_SIZE);
            $block = $this->bigBlockChain[$block];
        }

        return $data;
    }

    private function __readPropertySets(): void
    {
        $offset = 0;
        $this->props = [];
        $entryLen = strlen($this->entry);

        while ($offset < $entryLen) {
            $d = substr($this->entry, $offset, PROPERTY_STORAGE_BLOCK_SIZE);
            if (strlen($d) < PROPERTY_STORAGE_BLOCK_SIZE) {
                break;
            }

            $nameSize = ord($d[SIZE_OF_NAME_POS]) | (ord($d[SIZE_OF_NAME_POS + 1]) << 8);
            $type = ord($d[TYPE_POS]);
            $startBlock = GetInt4d($d, START_BLOCK_POS);
            $size = GetInt4d($d, SIZE_POS);

            $name = substr($d, 0, min($nameSize, PROPERTY_STORAGE_BLOCK_SIZE));
            $name = str_replace("\x00", '', $name);

            $this->props[] = [
                'name'       => $name,
                'type'       => $type,
                'startBlock' => $startBlock,
                'size'       => $size,
            ];

            if ($name === 'Workbook' || $name === 'Book') {
                $this->wrkbook = count($this->props) - 1;
            }

            if ($name === 'Root Entry') {
                $this->rootentry = count($this->props) - 1;
            }

            $offset += PROPERTY_STORAGE_BLOCK_SIZE;
        }
    }

    public function getWorkBook(): string
    {
        if ($this->wrkbook === null || !isset($this->props[$this->wrkbook])) {
            return '';
        }

        if ($this->props[$this->wrkbook]['size'] < SMALL_BLOCK_THRESHOLD) {
            if ($this->rootentry === null || !isset($this->props[$this->rootentry])) {
                return '';
            }

            $rootdata = $this->__readData($this->props[$this->rootentry]['startBlock']);
            $streamData = '';
            $block = $this->props[$this->wrkbook]['startBlock'];

            while ($block !== -2 && isset($this->smallBlockChain[$block])) {
                $pos = $block * SMALL_BLOCK_SIZE;
                $streamData .= substr($rootdata, $pos, SMALL_BLOCK_SIZE);
                $block = $this->smallBlockChain[$block];
            }

            return $streamData;
        }

        $numBlocks = intdiv($this->props[$this->wrkbook]['size'], BIG_BLOCK_SIZE);
        if ($this->props[$this->wrkbook]['size'] % BIG_BLOCK_SIZE !== 0) {
            $numBlocks++;
        }

        if ($numBlocks === 0) {
            return '';
        }

        $streamData = '';
        $block = $this->props[$this->wrkbook]['startBlock'];

        while ($block !== -2 && isset($this->bigBlockChain[$block])) {
            $pos = ($block + 1) * BIG_BLOCK_SIZE;
            $streamData .= substr($this->data, $pos, BIG_BLOCK_SIZE);
            $block = $this->bigBlockChain[$block];
        }

        return $streamData;
    }
};
?>
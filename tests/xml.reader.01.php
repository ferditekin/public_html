<?php
function xml2assoc(XMLReader $xml): array|string|null {
    $tree = null;
    while ($xml->read()) {
        switch ($xml->nodeType) {
            case XMLReader::END_ELEMENT:
                return $tree;

            case XMLReader::ELEMENT:
                $node = [
                    'tag'   => $xml->name,
                    'value' => $xml->isEmptyElement ? '' : xml2assoc($xml)
                ];
                if ($xml->hasAttributes) {
                    while ($xml->moveToNextAttribute()) {
                        $node['attributes'][$xml->name] = $xml->value;
                    }
                }
                // Ensure $tree is initialized as an array
                if (!is_array($tree)) {
                    $tree = [];
                }
                $tree[] = $node;
                break;

            case XMLReader::TEXT:
            case XMLReader::CDATA:
                // Cast $tree to string before concatenation to prevent PHP 8.4 deprecation warnings
                $tree = (string)$tree . $xml->value;
                break;
        }
    }
    return $tree;
}

// Check if the file was uploaded without errors
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['xml_file'])) {
    if ($_FILES['xml_file']['error'] === UPLOAD_ERR_OK) {
        $tmpFilePath = $_FILES['xml_file']['tmp_name'];

        $xml = new XMLReader();
        if ($xml->open($tmpFilePath)) {
            $assoc = xml2assoc($xml);
            $xml->close();

            echo '<pre>';
            print_r($assoc);
            echo '</pre>';
        } else {
            echo 'Failed to open the uploaded XML file.';
        }
    } else {
        echo 'File upload error code: ' . $_FILES['xml_file']['error'];
    }
}
?>

<!-- Minimal HTML Upload Form -->
<form method="post" enctype="multipart/form-data">
    <input type="file" name="xml_file" accept=".xml" required>
    <button type="submit">Upload & Parse XML</button>
</form>

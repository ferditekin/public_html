<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php

?>
<script type="text/javascript" >
<?php
echo 'const regiondb = {};';
SelectTreeNodeBoxScript();
?>

function setCities(chooser)
{
    const cityChooser = chooser.form.elements["node"];
    const choice = chooser.value;
    const db = regiondb[choice] || [];
    cityChooser.innerHTML = '<option value="">Bölüm seç...</option>';
    db.forEach(item => {
        const option = new Option(item.text, item.value);
        cityChooser.add(option);
    });
}
</script>
<?php

$j = 0;
echo "<table>";
echo "<tr>";
echo "
<th class='td2'>Organizasyon Adı</th>
<th class='td2'>Güzergah</th>
<th class='td2'>Adresi</th>
<th class='td2'>Posta Kodu</th>
<th class='td2'>Semt</th>
<th class='td2'>İlçe</th>
<th class='td2'>İl</th>
<th class='td2'>Telefon</th>
<th class='td2'>Sorumlu Adı</th>
<th class='td2'>Sorumlu Soyadı</th>
<th class='td2'>Sorumlu T.C. Kimlik</th>
<th class='td2'>Sorumlu Telefonu</th>
<th class='td2'>Sorumlu Açıklaması</th>
";
echo "</tr>";

//XML READER BEGIN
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

function assocToCleanArray(array $assoc): array {
    $result = [];

    foreach ($assoc as $node) {
        $tag = $node['tag'];
        // If 'value' is an array, recursively process child nodes; otherwise keep the string value
        $val = is_array($node['value']) ? assocToCleanArray($node['value']) : $node['value'];

        // Preserve attributes if present
        if (!empty($node['attributes'])) {
            $val = [
                '_attributes' => $node['attributes'],
                '_value'      => $val,
            ];
        }

        // If the same tag repeats (e.g., multiple <item> tags), group them into a list
        if (isset($result[$tag])) {
            if (!is_array($result[$tag]) || !array_is_list($result[$tag])) {
                $result[$tag] = [$result[$tag]];
            }
            $result[$tag][] = $val;
        } else {
            $result[$tag] = $val;
        }
    }

    return $result;
}

// Check if the file was uploaded without errors
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['xml_file'])) {
    if ($_FILES['xml_file']['error'] === UPLOAD_ERR_OK) {
        $tmpFilePath = $_FILES['xml_file']['tmp_name'];

        $xml = new XMLReader();
if ($xml->open($tmpFilePath)) {
    $assoc = xml2assoc($xml);
    $xml->close();

    if (is_array($assoc)) {
        $cleanArray = assocToCleanArray($assoc);

        // Example: loop through the resulting array
        foreach ($cleanArray as $key => $value) {
            echo "<strong>$key</strong>: ";
            print_r($value);
            echo "<br>";
        }
    }
}
		else {
            echo 'Failed to open the uploaded XML file.';
        }
    } else {
        echo 'File upload error code: ' . $_FILES['xml_file']['error'];
    }
}
//XML READER END



$querys = "";
$querycount = 0;
/*
for ($j = 2; $j <= $data->sheets[0]['numRows']; $j++)
{
	$query = "";
	echo "<tr>";
	for($k = 1; $k <= 13; $k++)
	{
		//echo "<td class='td5'>".mb_convert_encoding($data->sheets[0]['cells'][$j][$k], "UTF-8", "Auto")."</td>";
		//$det = mb_detect_encoding($data->sheets[0]['cells'][$j][$k], "auto");
		//$str = mb_convert_encoding($data->sheets[0]['cells'][$j][$k], "UTF-8");
		echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
		$query .= "#".strip_html_tags($data->sheets[0]['cells'][$j][$k])."#";

		if($k != 13)$query .= ", ";
	}
	echo "</tr>";
	$query .= ")";
	if($data->sheets[0]['cells'][$j][1] != "")
	{
		$querys .=  "<input type=\"hidden\" name=\"query".$j."\" value=\"".$query."\">\n";
		$querycount++;
	}
	
	if(($querycount)> 500)
	{
		print "<tr bgcolor='#FF0000'><td colspan='55' align='center'><br/><br/><br/><br/><h1>Bir seferde aktarım en fazla 501 ile sınırlıdır.</h1><br/><br/><br/><br/></td></tr>";
		break;
	}
}

echo "<tr><td colspan='55'>";
*/
?>
	<table border="0" cellspacing="1" cellpadding="1">
	  <tr> 
		<td><form <?php print 'action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="POST">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>
		<td> 
		  <form action="index.php?<?php echo encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>" method="POST">
			<?php SelectTreeBoxScript("tree"); ?>
			<select name="node">
			  <option value="0" selected >Bölüm seç...</option>
			</select>
			<input type="hidden" name="querycount" value="<?php echo $querycount; ?>">
			<input type="submit" name="Submit" value="Organizasyon/Güzergah Kayıtlarını İçeri Aktar">
			<input type="hidden" name="SAVE" value="<?php print $URLPE["PageId"]; ?>">
			<?php echo $querys; ?>
		  </form>
		</td>
	  </tr>
	</table>
<?php
echo "</td></tr>";
echo "</table>";
?>
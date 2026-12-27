<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	require_once("include/reader.php");

	global $template;

echo "<table>";
echo "<tr>";
echo "
<th class='td2'>Araç Plakası</th>
<th class='td2'>Ruhsat No</th>
<th class='td2'>Markası</th>
<th class='td2'>Modeli</th>
<th class='td2'>Model Yılı</th>
<th class='td2'>Araç No</th>
<th class='td2'>Türü</th>
<th class='td2'>Taşımacılık Ruhsatı</th>
<th class='td2'>Kapasite</th>
<th class='td2'>Bağlı Olduğu Yer</th>
<th class='td2'>Araç Sahibi Adı</th>
<th class='td2'>Araç Sahibi Soyadı</th>
<th class='td2'>Vergi Dairesi ve No</th>
<th class='td2'>Sosyal Güvenlik Numarası</th>
<th class='td2'>T.C. Kimlik</th>
<th class='td2'>Telefonu</th>
<th class='td2'>Açıklama</th>
";
echo "</tr>";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['xml_file']))
{
    if ($_FILES['xml_file']['error'] === UPLOAD_ERR_OK)
    {
        $rawContent = file_get_contents($_FILES['xml_file']['tmp_name']);
        $rawContent = str_replace(['<?phpxml', '<?phpmso-application'], ['<?xml', '<?mso-application'], $rawContent);

        $xml = new XMLReader();
        if ($xml->XML($rawContent))
        {
            $assoc = xml2assoc($xml);
            $xml->close();

            $rows = is_array($assoc) ? parseExcelAssocToRows($assoc) : [];
        }
    }
}


echo "<tr><td colspan='17'>";
?>
	<table border="0" cellspacing="1" cellpadding="1">
	  <tr> 
		<td><form <?php print 'action="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="post">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>
		<td> 
		  <form action="<?php echo $HOSTNAME; ?>index.php?<?php echo encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>" method="post">
			<input type="hidden" name="querycount" value="<?php echo $querycount; ?>">
			<input type="submit" name="Submit" value="Araç Tanımlarını İçeri Aktar">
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
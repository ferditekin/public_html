<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
    require_once("include/reader.php");

?>
<?php
	global $template, $_SESSION;
?>
<?php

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

$queryvalues = '';
$i = 0;
$j = 0;

if(isset($rows) && $rows != '')
{ 
  foreach($rows as $key => $value )
  {
      $queryvalues = "INSERT INTO `Transport_Organization` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , 
			`OrganizationName` , `ORoute` , `OAddress` , `OZipcode` ,  `OProvince` , `OState` , `OCity` , 
			`OTelephone` , `OCRName` , `OCRSirname` , `OCRSSN` , `OCRTelephone` , `ODescription`)  
			VALUES ";

      echo "<tr>";
      $queryvalues .= '( "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.(-1)*$_POST['tree'].'", "'.$_POST['node'].'", "'.date("Y-m-d").'", "'.date("H:m:s").'" ';
      $j = 0;
      foreach($value as $key1 => $value1 )
      {
          echo '<td>'.$value1;
          if($j == 0)$queryvalues .= ', "'.$value1.'"';
          else $queryvalues .= ', "'.$value1.'"';
          echo '</td>';

        $j++; 
      }
      $queryvalues .= ')';
      echo "</tr>";
      $i++;
       QueryDb($queryvalues);
  }
}

$querycount = $i;
echo "<tr><td colspan='13' align='center' class='td2'>[ ".$i." ] adet kayıt içeri aktarıldı.</td></tr>";

//echo  $queryvalues;
echo "<tr><td colspan='13'>";
?>

	<table border="0" cellspacing="1" cellpadding="1">
	  <tr> 
		<td><form <?php print 'action="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="post">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>
		<td>
      <?php 
      if($querycount > 0)
       { 
        echo $querycount.' adet kaydın içeri aktarma işlemi başarı ile tamamlandı'; 
       }
       else echo 'İçeri aktarma işlemi başarısız oldu.'; 
          
      ?>
		</td>
	  </tr>
	</table>
<?php
echo "</td></tr>";
echo "</table>";
?>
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
<th class='td2'>Markası</th>
<th class='td2'>Modeli</th>
<th class='td2'>Model Yılı</th>
<th class='td2'>Kapasite 1</th>
<th class='td2'>Kapasite 2</th>
<th class='td2'>Bağlı Olduğu Yer</th>
<th class='td2'>Şöför Adı</th>
<th class='td2'>Şöför Soyadı</th>
<th class='td2'>Şöför T.C. Kimlik</th>
<th class='td2'>Şöför Telefonu</th>
<th class='td2'>Şöför Ehliyet Türü</th>
<th class='td2'>Araç Kullanabilir Ruhsatı</th>
<th class='td2'>Servis No</th>
<th class='td2'>Gidiş</th>
<th class='td2'>Gidiş Başlangıç Saati</th>
<th class='td2'>Gidiş Bitiş Saati</th>
<th class='td2'>Gidiş Başlangıç Dakikası</th>
<th class='td2'>Gidiş Bitiş Dakikası</th>
<th class='td2'>Gidiş Başlangıç Tarihi</th>
<th class='td2'>Gidiş Bitiş Tarihi</th>
<th class='td2'>Gidiş Mesafesi</th>
<th class='td2'>Gidiş Pazartesi</th>
<th class='td2'>Gidiş Salı</th>
<th class='td2'>Gidiş Çarşamba</th>
<th class='td2'>Gidiş Perşembe</th>
<th class='td2'>Gidiş Cuma</th>
<th class='td2'>Gidiş Cumartesi</th>
<th class='td2'>Gidiş Pazar</th>
<th class='td2'>Dönüş</th>
<th class='td2'>Dönüş Başlangıç Saati</th>
<th class='td2'>Dönüş Bitiş Saati</th>
<th class='td2'>Dönüş Başlangıç Dakikası</th>
<th class='td2'>Dönüş Bitiş Dakikası</th>
<th class='td2'>Dönüş Başlangıç Tarihi</th>
<th class='td2'>Dönüş Bitiş Tarihi</th>
<th class='td2'>Dönüş Mesafesi</th>
<th class='td2'>Dönüş Pazartesi</th>
<th class='td2'>Dönüş Salı</th>
<th class='td2'>Dönüş Çarşamba</th>
<th class='td2'>Dönüş Perşembe</th>
<th class='td2'>Dönüş Cuma</th>
<th class='td2'>Dönüş Cumartesi</th>
<th class='td2'>Dönüş Pazar</th>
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

$queryvalues = '';
$i = 0;
$j = 0;

if(isset($rows) && $rows != '')
{ 
  foreach($rows as $key => $value )
  {
      $queryvalues = "INSERT INTO `Transport_Vehicle` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , 
						`VNumberPlate` , `VMark` , `VModel` , `VModelYear` , `VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , 
						`VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense` , `VServiceNo` , `Going` , `GFTimeHours` ,
						`GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` , `GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , 
						`GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` , `RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , 
						`RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` , `RDayFri` , `RDaySat` , `RDaySun` , `VDescription`) 
						VALUES ";

      echo "<tr>";
      $queryvalues .= '( "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.(-1)*$_POST['tree'].'", "'.$_POST['node'].'", "'.date("Y-m-d").'", "'.date("H:m:s").'" ';
      $j = 0;
      foreach($value as $key1 => $value1 )
      {
          echo '<td>'.$value1;
          if($j == 0)$queryvalues .= ', "'.$value1.'"';
		      else if ($j == 34|| $j == 35 || $j == 19 || $j == 20 )$queryvalues .= ', "'.ConvertHtmlToMysqlDate($value1).'"';
          else $queryvalues .= ', "'.$value1.'"';
          echo '</td>';

        $j++; 
      }
      $queryvalues .= ')';
      echo "</tr>";
      $i++;
      //QueryDb($queryvalues);
      //echo '<br /><br />'.$queryvalues;
  }
}

$querycount = $i;
echo "<tr><td colspan='45' align='center' class='td1'>[ ".$i." ] adet kayıt içeri aktarıldı.</td></tr>";

//echo  $queryvalues;
echo "<tr><td colspan='45'>";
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
        echo '<span style="color:green"> '.$querycount.' adet kaydın içeri aktarma işlemi başarı ile tamamlandı.</span>'; 
       }
       else echo '<span style="color:red">'.'İçeri aktarma işlemi başarısız oldu.'.'</span>'; 
          
      ?>
		</td>
	  </tr>
	</table>
<?php
echo "</td></tr>";
echo "</table>";
?>
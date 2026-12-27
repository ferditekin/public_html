<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	require_once("include/reader.php");

	global $template;

echo "<table>";
echo "<tr>";
echo "
<th class='td2'>Adı</th>
<th class='td2'>Soyadı</th>
<th class='td2'>Sorumlu Adı</th>
<th class='td2'>Sorumlu Soyadı</th>
<th class='td2'>Statüsü</th>
<th class='td2'>T.C. Kimlik</th>
<th class='td2'>E-mail</th>


<th class='td2'>Bölüm/Şube</th>
<th class='td2'>Sınıf No/Sicil No</th>
<th class='td2'>Kan Grubu</th>
<th class='td2'>Telefon</th>

<th class='td2'>Aracı Payı</th>

<th class='td2'>Taşıma Bedeli</th>
<th class='td2'>Taksit Sayısı</th>
<th class='td2'>Ödeme Şekli</th>
<th class='td2'>İndirim Oranı</th>
<th class='td2'>İndirim Nakit</th>

<th class='td2'>Pesinat</th>

<th class='td2'>KDV Oranı</th>


<th class='td2'>Gidiş Adresi</th>

<th class='td2'>Gidiş Semti</th>
<th class='td2'>Gidiş İlçesi</th>

<th class='td2'>Gidiş Posta Kodu</th>

<th class='td2'>Gidiş İli</th>

<th class='td2'>Dönüş Adresi</th>

<th class='td2'>Dönüş Semti</th>



<th class='td2'>Dönüş İlçesi</th>

<th class='td2'>Dönüş Posta Kodu</th>

<th class='td2'>Dönüş İli</th>
<th class='td2'>Gidiş</th>
<th class='td2'>Gidiş Başlangıç Saati</th>
<th class='td2'>Gidiş Başlangıç Dakikası</th>
<th class='td2'>Gidiş Bitiş Saati</th>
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
<th class='td2'>Dönüş Başlangıç Dakikası</th>

<th class='td2'>Dönüş Bitiş Saati</th>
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


//print_r($rows);

$queryvalues = '';
$i = 0;
$j = 0;

if(isset($rows) && $rows != '')
{ 
  foreach($rows as $key => $value )
  {
	/*
      $queryvalues = "INSERT INTO `Transport_Vehicle` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , 
						`VNumberPlate` , `VMark` , `VModel` , `VModelYear` , `VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , 
						`VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense` , `VServiceNo` , `Going` , `GFTimeHours` ,
						`GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` , `GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , 
						`GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` , `RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , 
						`RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` , `RDayFri` , `RDaySat` , `RDaySun` , `VDescription`) 
						VALUES ";
	*/
				$queryvalues =
						'INSERT INTO `Transport_Passenger` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , 
						 `PName`, `PSirname`, `RName`, `RSirname`, `PStatus`, `PSSN`, `PEmail`, `PDepartment`, 
						 `PDepartmentNo`, `PBloodType`, `PTelephone`, `PMediatorPortion`, `PPrice`, `PInstalment`, 
						 `PPaymentType`, `PDiscount`, `PDiscount2`, `PTotalPayment`, `PTaxs`, `PAddress`, `PProvince`, 
						 `PState`, `PZipcode`, `PCity`, `PAddress2`, `PProvince2`, `PState2`, `PZipcode2`, `PCity2`, 
						 `Going`, `GFTimeHours`, `GFTimeMinutes`, `GSTimeHours`, `GSTimeMinutes`, `GFDate`, `GSDate`, 
						 `GDistance`, `GDayMon`, `GDayTue`, `GDayWed`, `GDayThu`, `GDayFri`, `GDaySat`, `GDaySun`, 
						 `Returning`, `RFTimeHours`, `RFTimeMinutes`, `RSTimeHours`, `RSTimeMinutes`, `RFDate`, `RSDate`, 
						 `RDistance`, `RDayMon`, `RDayTue`, `RDayWed`, `RDayThu`, `RDayFri`, `RDaySat`, `RDaySun`, `PDescription`) 
						VALUES ';

      echo "<tr>";
      $queryvalues .= '( "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.(-1)*$_POST['tree'].'", "'.$_POST['node'].'", "'.date("Y-m-d").'", "'.date("H:m:s").'" ';
      $j = 0;
      foreach($value as $key1 => $value1 )
      {
          echo '<td>'.$key1.'<br />'.$value1;
          if($j == 0)$queryvalues .= ', "'.$value1.'"';
		  else if ($j == 34|| $j == 35 || $j == 49 || $j == 50 )$queryvalues .= ', "'.ConvertHtmlToMysqlDate($value1).'"';
          else $queryvalues .= ', "'.$value1.'"';
          echo '</td>';

        $j++; 
      }
      $queryvalues .= ')';
      echo "</tr>";
      $i++;
      QueryDb($queryvalues);
	  //echo '<br /><br />'.$queryvalues;
  }
}

$querycount = $i;
//echo  $queryvalues;
echo "<tr><td colspan='60' align='center' class='td1'>[ ".$i." ] adet kayıt içeri aktarıldı.</td></tr>";

//echo  $queryvalues;
echo "<tr><td colspan='60'>";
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
<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template, $LINK ;
	ConnectDb();
?>
<?php
$csv = [];
if 	(
    isset($_FILES['xml_file']) && 
    $_FILES['xml_file']['error'] === UPLOAD_ERR_OK && 
    is_uploaded_file($_FILES['xml_file']['tmp_name'])
	)
{
    // PHP 8.4 uyumluluğu için escape parametresi ("\\") açıkça belirtildi.
    // Excel'den gelen CSV dosyaları için ayırıcıyı ';' yapabilirsiniz.
    $delimiter = ';'; 
    
    $lines = file($_FILES['xml_file']['tmp_name'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if ($lines !== false) {
        $csv = array_map(
            fn(string $line): array => str_getcsv($line, $delimiter, '"', '\\'),
            $lines
        );
    }
	//print_r($csv);
}


//exit();
//else $filename = "";

if($csv == "")
{
	$message = "Dosya uzantısı '.CSV' olmak zorundadır. EXCEL dosyanızı csv formatında farklı kaydedin. Alan ayıracı olarak ';' ve metinler için herhangi bir eklenti kullanmayınız.";
}
else $message = "Dosya aktarma işlemi başarısız.";

if($csv != "")
{
	//$fd = fopen ($csv, "r");
	$j = 0;
	$querycount = 1;
	$querys = '';
	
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
	<th class='td2'>Kapasite 1</th>
	<th class='td2'>Kapasite 2</th>
	<th class='td2'>Bağlı Olduğu Yer</th>
	<th class='td2'>Araç Sahibi Adı</th>
	<th class='td2'>Araç Sahibi Soyadı</th>
	<th class='td2'>Vergi Dairesi ve No</th>
	<th class='td2'>Sosyal Güvenlik Numarası</th>
	<th class='td2'>T.C. Kimlik</th>
	<th class='td2'>Telefonu</th>
	<th class='td2'>Açıklama</th>
	<tr/>";	
}	

$i=0;
$j=0;
$check=0;
$querytemp = '';
foreach($csv as $key => $value)
{
	$check=0;
	echo '<tr>';
	if($i == 0 || $i == 1);
	else
	{
		$querytemp2 = '';
		foreach($value as $key1 => $value1)
		{
			if($key1 == 0)
			{
				$querytemp = "select count(*) from `Transport_OrgVehicle` where (ORGID='".$_SESSION['ORGID']."' AND VNumberPlate='".$value1."')";
				$ResultCheck = FetchDb($querytemp);
				

				if($ResultCheck['count(*)'] == 0)
				{
					$check=0;
					$querytemp2 .= ', "'.$value1.'"';
					
					echo '<td bgcolor="#00FF00">'.$value1.'</td>';
					$j++;
					
				}
				else
				{
					$check=1;
					//$querytemp2 .= ', "'.$value1.'"';
					
					echo '<td bgcolor="#FF0000">'.$value1.'</td>';
				}	

			}	
			else
			{
				if($check == 1)
				{	
					//$querytemp2 .= ', "'.$value1.'"';
					echo '<td bgcolor="#FF0000">'.$value1.'</td>';
				}
				else 
				{
					$querytemp2 .= ', "'.$value1.'"';
					echo '<td bgcolor="#00FF00">'.$value1.'</td>';
				}	
			}
		
		}

	if($querytemp2 != '')
	{
		//echo '<br /><br />'.$querytemp2;

		$query =
							'INSERT INTO `Transport_OrgVehicle` (`ORGID` , `USERID` , `Date` , `Time` , 
							`VNumberPlate` , `VLicenseNo` , `VMark` , `VModel` , `VModelYear` , `VNumber` , `VType` ,  
							`VTrafficLicense` , `VCapacity1` , `VCapacity2` , `VDependent` , `VRName` , `VRSirname` , 
							`VRTaxsNo` , `VRSSN2` , `VRSSN` , `VRTelephone` , `VDescription`)   
							VALUES  ('
							.'"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'",
							  "'.date("Y-m-d").'", "'.date("H:m:s").'" '.$querytemp2.')';

					QueryDb($query);

	}	

	}
	
	echo '</tr>';
	$i++;
}	
$querycount = ($i-2);

echo "<tr><td colspan='18' align='center' class='td2'>Aktarılan kayıt sayısı ".$j." / ".$querycount."</td></tr>";
echo "<tr><td colspan='18'>";
?>
	<table border="0" cellspacing="1" cellpadding="1">
	  <tr> 
		<td><form <?php print 'action="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="post">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>

	  </tr>
	</table>
<?php	
	echo "</td></tr>";
	echo "</table>";	


?>
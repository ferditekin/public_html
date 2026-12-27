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

if($csv == "")
{
	$message = "Dosya uzantısı '.CSV' olmak zorundadır. EXCEL dosyanızı csc formatında farklı kaydedin. Alan ayıracı olarak ';' ve metinler için herhangi bir eklenti kullanmayınız.";
}
else
{
	 $message = "";
}	

if($csv != "")
{
	//$fd = fopen ($filename, "r");
	$j = 0;
	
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
<th class='td2'>Açıklama</th>";	

	echo "</tr>";	
	
	$querys = "";
	$querycount = 0;
	$j = 2;
	$t = 0;
	
	//$CPROC = date("Y-m-d").rand(10000000,99999999);
	//ConnectDb();
	
	$i=0;
$j=0;
$check=0;
$querytemp2 = '';
foreach($csv as $key => $value)
{
	$check=0;
	echo '<tr>';
	if($i == 0 || $i == 1);
	else
	{
		$j = 0;
		$querytemp2 = '';
		foreach($value as $key1 => $value1)
		{
			//if($key1 == 0)
			{
				if(1)
				{
					$check=0;
					if ($j == 34|| $j == 35 || $j == 19 || $j == 20 )$querytemp2 .= ', "'.ConvertHtmlToMysqlDate($value1).'"';
					else $querytemp2 .= ', "'.$value1.'"';
					
					echo '<td bgcolor="#00FF00">'.$value1.'</td>';
					$j++;
					
				}	
			}	
		
		}

	if($querytemp2 != '')
	{
		if(isset($_POST['tree']))$NTREE = $_POST['tree'];
		if(isset($_POST['node']))$NSERVICE = $_POST['node'];
		//echo '<br /><br />'.$querytemp2;

							$query =
							'INSERT INTO `Transport_Vehicle` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , 
							`VNumberPlate` , `VMark` , `VModel` , `VModelYear` , `VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , 
							`VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense` , `VServiceNo` , `Going` , `GFTimeHours` ,
							`GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` , `GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , 
							`GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` , `RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , 
							`RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` , `RDayFri` , `RDaySat` , `RDaySun` , `VDescription`) 
							VALUES  ('
							.'"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.(-1 * $NTREE).'", "'.$NSERVICE.'", "'.date("Y-m-d").'", "'.date("H:m:s").'" 
							'.$querytemp2.')';

					//echo ' <br /><br /> '.$query;
					QueryDb($query);

	}	

	}
	
	echo '</tr>';
	$i++;
}	
$querycount = ($i-2);
	
echo "<tr><td colspan='45'>";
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
			<input type="hidden" name="SAVE" value="<?php print $URLPE["PageId"]; ?>">
			<?php
			if($querycount > 0)
			{
				echo 'Aktarıma uygun olan '.$querycount.' adet araç kaydını içeri aktarıldı';
				//printf ("<input type='submit' name='Submit' value='Aktarıma uygun olan [%d] adet şema, organizasyon ve araç kaydını içeri aktar'>",$querycount);
				//echo $querys;
			}
			?>
		  </form>
		</td>
	  </tr>
	</table>
<?php	
	echo "</td></tr>";
	echo "</table>";	
}
else
{
	echo
	'
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
		<tr><td >
			<fieldset>
			<legend>'.$WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'</legend>
			<table border="0" cellspacing="1" cellpadding="1">
			  <tr><td class="attension1">'.$message.'</td></tr>
			  <tr> 
				<td><form method="post" action="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'">
					<input name="record" type="hidden" id="record" value="Edit" />
					<input name="Input" type="submit" value="&lt;&lt; Geri" />
				  </form></td>

			  </tr>
			</table>
		</fieldset>
		</td></tr>
	</table>
	';
}
?>
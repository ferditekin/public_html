<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	global $template, $LINK;

	ConnectDb();

echo "<table>";
echo "<tr>";
echo "
<th class='td2'>Organizasyon Adı</th>
<th class='td2'>Vergi Dairesi ve No</th>
<th class='td2'>Sosyal Güvenlik Numarası</th>
<th class='td2'>T.C. Kimlik</th>
<th class='td2'>Adres</th>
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
	$message = "Dosya uzantısı '.CSV' olmak zorundadır. EXCEL dosyanızı csv formatında farklı kaydedin. Alan ayıracı olarak ';' ve metinler için herhangi bir eklenti kullanmayınız.";
}
else $message = "Dosya aktarma işlemi başarısız.";

/*
if(isset($rows) && $rows != '')
{ 
  foreach($rows as $key => $value )
  {
      $queryvalues = "INSERT INTO `Transport_OrgOrganization` ( `ORGID` , `USERID` , `Date` , `Time` , 
						`OrganizationName` , `OTaxsNo` , `OSSN` , `OSSN2` , `OAddress` , `OZipcode` ,  
						`OProvince` , `OState` , `OCity` , `OTelephone` , `ORName` , `ORSirname` , `ORSSN` , `ORTelephone` , `ODescription`)  
						VALUES  (";

      echo "<tr>";
      $queryvalues .= '"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.(-1)*$_POST['tree'].'", "'.$_POST['node'].'", "'.date("Y-m-d").'", "'.date("H:m:s").'" ';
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
	  echo ' <br /> burası '.$queryvalues.'<br />';
       //QueryDb($queryvalues);
  }
}
$querycount = $i;
*/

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
				$querytemp = "select count(*) from `Transport_OrgOrganization` where (ORGID='".$_SESSION['ORGID']."' AND OrganizationName='".$value1."')";
				$ResultCheck = FetchDb($querytemp);
				
				if($ResultCheck['count(*)'] == 0|| $ResultCheck['count(*)'] == '' )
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
						'INSERT INTO `Transport_OrgOrganization` ( `ORGID` , `USERID` , `Date` , `Time` , 
						`OrganizationName` , `OTaxsNo` , `OSSN` , `OSSN2` , `OAddress` , `OZipcode` ,  
						`OProvince` , `OState` , `OCity` , `OTelephone` , `ORName` , `ORSirname` , `ORSSN` , `ORTelephone` , `ODescription`)  
						VALUES  ("'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'",
							  "'.date("Y-m-d").'", "'.date("H:m:s").'" '.$querytemp2.')';

					//echo '<br /> burası '.$query.' <br />';
					QueryDb($query);

	}	

	}
	if($check==1)$i--;
	echo '</tr>';
	$i++;
}	
$querycount = ($i-2);

echo "<tr><td colspan='15' align='center' class='td2'>[ ".$querycount." ] adet kayıt içeri aktarıldı.</td></tr>";

//echo  $queryvalues;
echo "<tr><td colspan='15'>";
?>
	<table border="0" cellspacing="1" cellpadding="1">
	  <tr> 
		<td><form <?php print 'action="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="post">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>
		<td> 
		  Organizasyon Tanımlarını İçeri Aktarıldı.
		</td>
	  </tr>
	</table>
<?php
echo "</td></tr>";
echo "</table>";
?>
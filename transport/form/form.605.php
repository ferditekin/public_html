<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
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
        <table border="0" align="center" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td>
<?php
				print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong> ".$WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."</strong></legend>";

				print
				'
					<form enctype="multipart/form-data" 
					  action="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'" method="post">
					  <input type="hidden" name="MAX_FILE_SIZE" value="2000000" />
					  <table width="600">
					  <tr>
					  <td>Dosya adı:</td>
					  <td colspan="2"><input disabled type="file" name="xml_file" /></td>
					 </tr>
					  <tr>
					  	<td >Şema adı:</td>
					  	<td colspan="2">';
					  	SelectTreeBoxScript("tree");
						echo '<select disabled name="node">
						<option value="0" selected >Bölüm seç...</option>
						</select>
						</td>
					  </tr>
					 <tr> 
					  <td colspan="3"><input type="submit" disabled value="Araç Tanımlarını İçeri Aktar" /><input name="VALIDATE" type="hidden" id="VALIDATE" value="'.$URLPE["PageId"].'" /></td>
					 </tr>
					  </table>
					  </form>
				';
					
				print "</fieldset>";
				print "</td></tr></table>";			
			
		?>
              </td>
          </tr>
        </table>
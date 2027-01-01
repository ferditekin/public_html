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

function setCities(chooser) {
    const cityChooser = chooser.form.elements["node"];
    const choice = chooser.value;
    const db = regiondb[choice] || [];

    // Listeyi sıfırla
    cityChooser.options.length = 0;

    // Varsayılan seçeneği nesne olarak ekle (HTML etiketi yazmadan)
    cityChooser.add(new Option("Bölüm seç...", ""));

    // Yeni seçenekleri ekle
    db.forEach(item => {
        cityChooser.add(new Option(item.text, item.value));
    });
}
</script>

<?php
	$check0 = '<img src="'.$HOSTNAME.$template.'16-em-check-0.gif" width="16" height="16" alt="check1" />';
	$check1 = '<img src="'.$HOSTNAME.$template.'16-em-check-1.gif" width="16" height="16" alt="check2" />';
  if(isset($_POST['tree']))$temptree = $_POST['tree']; else $temptree = '';
  //if(isset($_POST['tree0']))$temptree2 = $_POST['tree0']; else $temptree2 = '';
	if(isset($_POST['node']))$tempnode = $_POST['node']; else $tempnode = '';
  //if(isset($_POST['node0']))$tempnode2 = $_POST['node0']; else $tempnode2 = '';

	if(isset($_POST["tree"])  && isset($_POST["node"]))
	{
		if($_POST["tree"] == 0  || $_POST["node"] == 0)
		{
			$error = 1;
			$message = "Şema alt bölümü taşıma işlemi için organizasyon ve bölüm seçmelisiniz.";
		}	
		else
		{
			$error = 0;
			$message = "Kayıtların taşınacağı şema alt bölümünü seçiniz.";
		}
	}
	
	if($error == 0)
	{
		$style = 'class="success1"';
	}
	else
	{
		$style = 'class="attension1"';
	}
	
?>
      <table width="100%" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."  (2. Aşama)"; ?></strong></legend> Kayıtların taşınacağı şema alt bölümünü seçiniz.
            <table width="100%" cellpadding="0" cellspacing="0" >
            <tr>
            <td><br/><br/>
            <table width="100%" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>>
							  <?php echo $message; ?>
                            </td>
                          </tr>
                        </table>
            </td>
            </tr>
                    <tr> 
                      <td colspan="2"> 
                        <br/> <table cellspacing="1" cellpadding="1">
                          <tr>
                          <td>
                          <form method="post" action="">
                            <fieldset>
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                            </fieldset>
                              </form>
                          </td>
                          <?php if($error == 0){ ?>
                          <td> <form method="post" action="">
                            <fieldset>
                                <?php SelectTreeBoxScript("tree"); ?>
                                <select name="node">
                                  <option value="0" selected="selected" >Bölüm seç...</option>
                                </select>
                                <input name="tree0" type="hidden" value="<?php if(isset($temptree))echo $temptree; else echo $temptree; ?>" />
                                <input name="node0" type="hidden" value="<?php if(isset($tempnode))echo $tempnode; else echo $tempnode; ?>" />
                                <input name="Input" type="submit" value="Kayıtları bu bölüme taşı" />
                                <input name="SAVE" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                            </fieldset>
                              </form>
                              </td>
                              <?php } ?>
                          </tr> 
                        </table>
                      </td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>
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
	$check0 = '<img src="'.$HOSTNAME.$template.'16-em-check-0.gif" width="16" height="16" title="check1" />';
	$check1 = '<img src="'.$HOSTNAME.$template.'16-em-check-1.gif" width="16" height="16" title="check2" />';


	
?>
      <table width="100%" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."  (1. Aşama)"; ?></strong></legend> Öncelikle taşıyacağınız kayıtların bulunduğu şema alt bölümünü seçiniz.
            <table width="100%" cellpadding="0" cellspacing="0" >
                    <tr> 
                      <td colspan="2" > 
                        <br/> <table cellspacing="1" cellpadding="1">
                          <tr><td> <form method="post" action="">
                            <fieldset>
                                <?php SelectTreeBoxScript("tree"); ?>
                                <select name="node">
                                  <option value="0" selected="selected" >Bölüm seç...</option>
                                </select>
                                <input name="Input" type="submit" value="Sonraki aşamaya geç" />
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                                </fieldset>
                              </form>
                              </td>
                          </tr>
                        </table>
                      </td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>
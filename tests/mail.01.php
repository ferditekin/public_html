<?php
// Source - https://stackoverflow.com/q/39770121
// Posted by Frodo, modified by community. See post 'Timeline' for change history
// Retrieved 2026-12-26, License - CC BY-SA 3.0

 //SEND EMAIL
$destination = $destination;
$subject = "Issue - " . {issue_number};
$body = "Mr(s). Issuer <br/><br/>

rest of the message";

$header = 'MIME=Version: 1.0' . "\r\n";
$header .= 'Content-type: text/html; charset=iso8859-1' . "\r\n";
$header .= "To: <$destination" . "\r\n";
$header .= 'From: Issues Central <issuescentral@myisp.com>' . "\r\n";

mail('ferditekin@outlook.com','baslık','body','');

?>
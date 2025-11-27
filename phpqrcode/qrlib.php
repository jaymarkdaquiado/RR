<?php
class QRcode {
    public static function png($text, $outfile = false, $level = 'L', $size = 3, $margin = 4) {
        // Generate QR using API (can be replaced with local library if needed)
        $encodedText = urlencode($text);
        $url = "https://api.qrserver.com/v1/create-qr-code/?data={$encodedText}&size=" . ($size * 50) . "x" . ($size * 50);

        $data = @file_get_contents($url);
        if ($data === false) {
            die("QR generation failed. Check internet or URL fopen settings.");
        }

        if ($outfile) {
            $dir = dirname($outfile);
            if (!file_exists($dir)) mkdir($dir, 0777, true);
            file_put_contents($outfile, $data);
        } else {
            header('Content-Type: image/png');
            echo $data;
        }
    }
}
?>

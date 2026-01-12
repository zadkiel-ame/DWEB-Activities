<?php
$text = 'Holy angel university';
$name = 'Joseph Macapagal';
$rrChar = '/cars/images/toyota/';
$num = 3.5;
$places = 0;
$down_num = -3.5;
?>



<html>
    <head>
        <style>
            body {background-color: lightblue;}
            h3 {
                color: green;
                font-family: verdana;
                font-size: 20px;
            }
            b {
                color: black;
                font-family: verdana;
                font-size: 15px;
            }
        </style>
        <body>
            <p>
            <!-- Holy Angel University-->
                <br><h3><?php echo $text; ?></h3>
                <b>Lowercase:</b>
                <?= strtolower($text) ?><br>
                <b>Uppercase:</b>
                <?= ucwords($text) ?><br>
                <b>Capitalize:</b>
                <?= strtoupper($text) ?><br>
                
            <!-- Name -->
                <br><h3><?php echo $name; ?></h3>
                <b>Character count:</b>
                <?= strlen($name) ?><br>
                <b>Word count:</b>
                <?= str_word_count($name) ?><br>

            <!-- Remove/Replace Characters -->
                <br><h3><?php echo $rrChar; ?></h3>
                <b>Remove Left Whitespace:</b>
                <?= ltrim($rrChar, "/"); ?><br>

                <b>Remove Right Whitespace:</b>
                <?= rtrim($rrChar, "/"); ?><br>

                <b>String Replace:</b>
                <?= str_replace("images", "img", $rrChar); ?><br>
                
                <b>String Ireplace:</b>
                <?= str_ireplace("IMAGES", "img", $rrChar); ?><br>

                <b>String Repeat:</b>
                <?= str_repeat($rrChar, 3); ?><br>

            <!-- Other Built-in Functions-->
                <br><h3>Other Built-in Functions</h3>
                <h4>Rounding Off Numbers</h4>
                <!-- Round offs-->
                <b>Number to Round-Off: </b>
                <?php echo $num; ?><br>
                <b>Round up: </b>
                <?= round($num, $places, PHP_ROUND_HALF_UP); ?><br>

                 <b>Round down: </b>
                <?= round($down_num, $places, PHP_ROUND_HALF_DOWN); ?><br>
            </p>
        </body>
    </head>
</html>

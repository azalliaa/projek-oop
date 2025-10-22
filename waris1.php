<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    class Orang
    {
        protected $nama;
        function __construct($nama)
        {
            $this->nama = $nama;
        }
        function UcapSalam()
        {
            echo "Hallo. Nama Saya adalah " . $this->nama . "<br>";
        }
    }
    ?>
</body>

</html>
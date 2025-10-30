<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>soal 1</title>
    <style> 
        .kotak { 
            width: 90px; 
            height: 50px; 
            background-color: salmon; 
            text-align: center; 
            line-height: 50px; 
            margin: 3px; 
            float: left; 
        } 
        .clear { 
            clear: both; 
        } 
    </style>
</head>
<body>
    <?php $DaftarBuah = [ "Apel", "Jeruk", "Mangga", "Pisang", "Anggur"]; ?>

    <?php for($i=0; $i<count($DaftarBuah); $i++){ ?> 
        <div class="kotak"><?php echo $DaftarBuah[$i]; ?></div> 
    
    <?php } ?> 
        <div class="clear"></div>

</body>
</html>

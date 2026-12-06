<?php

$etudiantsNote = ['JOHN'=>9 , 'BOB'=>15.5 , 'RAYANE'=>7 , 'ROSIE'=>13];   //declaration tableau assosiative slide '64'
function estAdmissible($note){          //declaration de fonction slide '71'
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Document</title>
</head>
<body>
    <table id='table1' border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>

        </tr>
        <?php
       
       foreach ($etudiantsNote as $nom => $note ){     //boucle foreach slide '69'
            if (estAdmissible($note)){                  //condition if else slide '67'
                $couleur = 'rgb(136,248,136)' ;
            }
            else {
                $couleur = 'rgb(251,173,173)';
            }
       
       ?> 
        <tr class='row'>
            <td class='etud'><?php echo $nom ?></td>
            <td class='note' style='background-color:<?php echo $couleur;?>'><?php echo $note?></td>
        </tr>
        <?php }?>
         
    </table>
</body>
</html>
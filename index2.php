<?php
  $serveurs=[   //declaration de tableau associatif slide '64'
    'api-01'   => ['cpu' => 45, 'ram' => 60, 'status' => '1'],
    'api-02'   => ['cpu' => 92, 'ram' => 78, 'status' => '1'],
    'db-prod'  => ['cpu' => 70, 'ram' => 95, 'status' => '1'],
    'web-01'   => ['cpu' => 30, 'ram' => 40, 'status' => '1'],
    'web-02'   => ['cpu' => 55, 'ram' => 65, 'status' => '0'],
    'cache-01' => ['cpu' => 88, 'ram' => 92, 'status' => '1']
    ];
  $score=0;              //declaration de variable slide ''
  $etat='';
  $total_online_servers =0;
  $moy_scores=0;
  $best_ser='';
  $meyscore=0;
?>


<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Document</title>
</head>
<body>
  <table  id='table1' border='1' >
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <TH>Status</TH>
            <th>Score</th>
            <th>Etat</th>

        </tr>
       
        <?php
       
       foreach ($serveurs as $serveur => $info ){  //boucle foreach slide '69'
           $score=100 - ($info['cpu']+$info['ram'])/2;    //operation ariithmetique slide '66'
           if($info['status']==='1'){  //condition if elseif else slide '67'
            $statut='online';
            $total_online_servers++;
           } else {
            $statut='offline';
           }


           if($info['status']=='0') {
            $etat='ATTENTION';
            $couleur='rgb(200,200,200)';
           } elseif ($score>=50){
            $etat='OK';
            $couleur='rgb(180,255,180)' ; 
           } elseif( $info['cpu']>85 OR $info['ram']>90){    //operation logique slide '66'
             $etat='CRITIQUE';
             $couleur='rgb(255,180,180)';
           }else{
            $etat='ATTENTION';
            $couleur='rgb(255,220,150)';
           }

        $moy_scores+=$score;
        if($meyscore<=$score){
            $meyscore=$score;
            $best_ser=$serveur;
        }
       ?> 
        <tr class='row' style='background-color:<?php echo $couleur;?>'>  
            <td class='serveur' ><?php echo $serveur ;?></td>     
            <td class='cpu'><?php echo $info['cpu']; ?></td>
            <td class='ram'><?php echo $info['ram']; ?></td>
            <td class='status'><?php echo $statut; ?></td>
            <td class='score'><?php echo $score ?></td>
            <td class='etat'><?php echo $etat ?></td>
        </tr>
        <?php }
        $moy_scores/=6;
        
        ?>
         
    </table>  
     <h2>Resume</h2> 
    <p>Serveurs online: <span Id= total_online_servers><?php echo $total_online_servers ;?></span> </p>
    <p>Score moyen: <span id='moy_scores'><?php echo $moy_scores; ?></span></p> 
    <p>Meilleur serveur: <span id='best_serv'><?php echo $best_ser . '('. $meyscore .')'; ?></span> </p>

</body>
</html>
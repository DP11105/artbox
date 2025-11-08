<?php include_once( __DIR__ . "\header.php");
      include_once( __DIR__ . "\oeuvres.php");
      
?>
   
   <main>
       <div id="liste-oeuvres">
           <?php foreach ($oeuvres as $oeuvress) : ?>
                <article class="oeuvre">
                  <a href= "detail.php?id=<?= $oeuvress['numero'] ?>"> 
                    <img src="<?php echo $oeuvress['image']; ?> ">
                    <h2> <?php echo $oeuvress['titre']; ?> </h2>
                    <p class="description"> <?php echo $oeuvress['auteur']; ?> </p>
                </a>
                </article>
           <?php endforeach ?>

       </div>
   </main>
  <?php include_once(__DIR__ .'\footer.php'); ?>
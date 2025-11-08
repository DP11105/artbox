<?php include_once ( __DIR__ . "\oeuvres.php"); ?>

<?php $position = $_GET['id']; ?>

<?php if (isset($oeuvres[$position])) {
    $oeuvre = $oeuvres[$position];
} else {
    echo "Oeuvre non trouvée.";
    exit; 
}
    ?>

<?php include_once ( __DIR__ . "\header.php") ; ?>

<main>
    <article id="detail-oeuvre">
        <div id="img-oeuvre">
            <img src= "<?php echo $oeuvre['image'] ?>" alt="<?php echo $oeuvre['description_img'] ?> ">
        </div>
        <div id="contenu-oeuvre">
            <h1> <?php echo ($oeuvre['titre']) ?></h1>
            <p class="description"><?php echo $oeuvre['auteur'] ?></p>
            <p class="description-complete">
                <?php echo $oeuvre['description'] ?>
            </p>
        </div>
    </article>
</main>
<?php include_once ( __DIR__ . "/footer.php"); ?>
     


<div class="card_project">
    <img src="../assets/img/<?= $card['photo']?>.png" alt="<?= $card['photo']?>">
    <h3><?= $card['title']?></h3>
    <p><?= $card['presentation'] ?></p>
    <div class="link_project">
       <a href="<?= $card['link_page'] ?>" class="button">voir le resultat</a>
       <a href="<?= $card['link_github'] ?>" class="button">voir le code</a>
    </div>
</div>


<?php
$pageTitleMr = 'फोटो गॅलरी';
$pageTitleEn = 'Photo Gallery';
require __DIR__ . '/includes/header.php';

$tiles = [
    ['label' => 'योग दिन', 'img' => 'yogdin.jpeg', 'grad' => 'linear-gradient(135deg,#1F4B44,#3C7A6F)'],
    ['label' => 'क्रीडा दिवस', 'img' => 'cycleday.jpeg', 'grad' => 'linear-gradient(135deg,#A66E1E,#C98A2B)'],
    ['label' => 'बक्षीस वितरण सोहळा', 'img' => 'gift_ceremony.jpeg', 'grad' => 'linear-gradient(135deg,#2B655C,#12302C)'],
    ['label' => 'अजित दादांची जयंती', 'img' => 'Ajitdada.jpeg', 'grad' => 'linear-gradient(135deg,#C98A2B,#5A4638)'],
    ['label' => 'नृत्य', 'img' => 'Dance.jpeg', 'grad' => 'linear-gradient(135deg,#12302C,#C98A2B)'],
    /*['label' => 'जिल्हा शालेय क्रीडा स्पर्धा', 'img' => 'yogdin.jpeg', 'grad' => 'linear-gradient(135deg,#3C7A6F,#A66E1E)'],
    ['label' => 'आदिवासी क्रीडा प्रबोधिनी', 'img' => 'yogdin.jpeg', 'grad' => 'linear-gradient(135deg,#5A4638,#2B655C)'],
    ['label' => 'कबड्डी अजिंक्यपद स्पर्धा', 'img' => 'yogdin.jpeg', 'grad' => 'linear-gradient(135deg,#1F4B44,#C98A2B)'],*/
];
?>
<section class="page-head">
  <div class="container">
    <span class="crumb"><a href="index.php">मुख्य पान</a> / फोटो गॅलरी</span>
    <h1>फोटो गॅलरी</h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="gallery-grid">
      <?php foreach ($tiles as $t): ?>
      <div class="gallery-item">
        <a href="images/gallery/<?= $t['img'] ?>" data-lightbox="NBD-gallery" data-title="<?= $t['label'] ?>">
          <img src="images/gallery/<?= $t['img'] ?>" alt="<?= $t['label'] ?>">
        </a>
        <span><?= $t['label'] ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

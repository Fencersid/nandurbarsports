<?php
$pageTitleMr = 'क्रीडा संकुल';
$pageTitleEn = 'Sports Complex';
require __DIR__ . '/includes/header.php';

$complexes = [
    ['नाव' => 'जिल्हा क्रीडा संकुल, नंदुरबार', 'सुविधा' => 'धावपट्टी, फुटबॉल मैदान, बॅडमिंटन हॉल'],
    ['नाव' => 'तालुका क्रीडा संकुल, शहादा', 'सुविधा' => 'क्रिकेट मैदान, व्यायामशाळा'],
    ['नाव' => 'तालुका क्रीडा संकुल, तळोदा', 'सुविधा' => 'खो-खो व कबड्डी मैदान'],
    ['नाव' => 'आदिवासी क्रीडा प्रबोधिनी मैदान, तोरणमाळ', 'सुविधा' => 'तिरंदाजी सराव केंद्र, धावपट्टी'],
    ['नाव' => 'तालुका क्रीडा संकुल, अक्कलकुवा', 'सुविधा' => 'व्हॉलीबॉल व कबड्डी मैदान'],
    ['नाव' => 'तालुका क्रीडा संकुल, नवापूर', 'सुविधा' => 'प्रस्तावित क्रीडा सुविधा'],
];
?>
<section class="page-head">
  <div class="container">
    <span class="crumb"><a href="index.php">मुख्य पान</a> / क्रीडा संकुल</span>
    <h1>क्रीडा संकुल यादी</h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <p style="max-width:70ch;">जिल्ह्यातील तालुकास्तरावर उभारण्यात आलेल्या क्रीडा संकुलांमुळे स्थानिक खेळाडूंना सराव व स्पर्धांसाठी दर्जेदार सुविधा उपलब्ध झाल्या आहेत.</p>
    <div class="grid grid-3">
      <?php foreach ($complexes as $c): ?>
      <div class="card">
        <span class="tag">क्रीडा संकुल</span>
        <h3><?= htmlspecialchars($c['नाव']) ?></h3>
        <p><?= htmlspecialchars($c['सुविधा']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
$pageTitleMr = 'क्रीडा स्पर्धा';
$pageTitleEn = 'Competitions';
require __DIR__ . '/includes/header.php';

$results = [
    ['स्पर्धा' => 'जिल्हा शालेय ॲथलेटिक्स स्पर्धा', 'गट' => '१४ वर्षांखालील', 'निकाल' => 'शहादा तालुका प्रथम', 'निक' => 'pdf/test.pdf'],
    ['स्पर्धा' => 'जिल्हा कबड्डी स्पर्धा', 'गट' => 'खुला गट', 'निकाल' => 'नंदुरबार तालुका प्रथम', 'निक' => 'pdf/test.pdf'],
    ['स्पर्धा' => 'जिल्हा तिरंदाजी स्पर्धा', 'गट' => '१७ वर्षांखालील', 'निकाल' => 'धडगाव तालुका प्रथम', 'निक' => 'pdf/test.pdf'],
];
?>
<section class="page-head">
  <div class="container">
    <span class="crumb"><a href="index.php">मुख्य पान</a> / क्रीडा स्पर्धा</span>
    <h1>क्रीडा स्पर्धा</h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="divider"><svg class="contour" viewBox="0 0 64 22"><path d="M0 16 Q16 4 32 14 T64 8"/></svg><span>वेळापत्रक</span></div>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>दिनांक</th><th>स्पर्धा</th><th>ठिकाण</th></tr></thead>
        <tbody>
          <tr><td>१० ऑगस्ट २०२६</td><td>जिल्हा शालेय ॲथलेटिक्स स्पर्धा</td><td>जिल्हा क्रीडा संकुल, नंदुरबार</td></tr>
          <tr><td>२४ ऑगस्ट २०२६</td><td>जिल्हा कबड्डी अजिंक्यपद स्पर्धा</td><td>तालुका क्रीडा संकुल, शहादा</td></tr>
          <tr><td>१४ सप्टेंबर २०२६</td><td>जिल्हा तिरंदाजी स्पर्धा</td><td>आदिवासी क्रीडा प्रबोधिनी, तोरणमाळ</td></tr>
        </tbody>
      </table>
    </div>

    <div class="divider"><svg class="contour" viewBox="0 0 64 22"><path d="M0 16 Q16 4 32 14 T64 8"/></svg><span>मागील निकाल</span></div>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>स्पर्धा</th><th>गट</th><th>निकाल</th><th>निक</th></tr></thead>
        <tbody>
          <?php foreach ($results as $r): ?>
          <tr><td><?= htmlspecialchars($r['स्पर्धा']) ?></td><td><?= htmlspecialchars($r['गट']) ?></td><td><?= htmlspecialchars($r['निकाल']) ?></td>
          <td>
        <?php 
        $pdf = $r['निक'] ?? ''; 
        if($pdf != ''): ?>
            <a href="<?= htmlspecialchars($pdf) ?>" download target="_blank" class="btn-pdf">PDF Download</a>
        <?php else: ?>
            <span>-</span>
        <?php endif; ?>
    </td></tr>
          <?php endforeach; 
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

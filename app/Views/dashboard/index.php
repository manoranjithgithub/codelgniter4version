<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-3">
  <div class="col-md-4">
    <div class="card p-3">
      <h6>Total Visitors</h6>
      <h2><?= number_format($totalVisitors) ?></h2>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <h6>Visitors Today</h6>
      <h2><?= number_format($todayVisitors) ?></h2>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <h6>Recent</h6>
      <p class="mb-0">Last 10 visitors</p>
    </div>
  </div>
</div>

<div class="row mb-4">
  <div class="col-lg-8">
    <div class="card p-3">
      <h6>Visitors (Last 7 days)</h6>
      <canvas id="visitorsChart" height="120"></canvas>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card p-3">
      <h6>Recent Visitors</h6>
      <ul class="list-group list-group-flush">
        <?php foreach ($recent as $r): ?>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div class="fw-bold"><?= esc($r['name']) ?></div>
              <div class="small text-muted"><?= esc($r['purpose']) ?> · <?= esc($r['phone']) ?></div>
            </div>
            <span class="badge bg-secondary"><?= date('M j, H:i', strtotime($r['created_at'])) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card p-3">
      <h6>All Visitors (Latest 20)</h6>
      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr><th>#</th><th>Name</th><th>Phone</th><th>Purpose</th><th>Vehicle</th><th>Time</th></tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $i => $r): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= esc($r['name']) ?></td>
              <td><?= esc($r['phone']) ?></td>
              <td><?= esc($r['purpose']) ?></td>
              <td><?= esc($r['vehicle']) ?></td>
              <td><?= esc($r['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
  const labels = <?= json_encode($chartLabels) ?>;
  const data = <?= json_encode($chartData) ?>;

  const ctx = document.getElementById('visitorsChart');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Visitors',
        data: data,
        backgroundColor: 'rgba(54, 162, 235, 0.6)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, precision: 0 }
      }
    }
  });
</script>

<?= $this->endSection() ?>

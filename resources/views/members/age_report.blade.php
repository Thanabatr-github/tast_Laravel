@extends('layout')

@section('content')
<h3>รายงานจำนวนสมาชิกตามอายุ (0–100 ปี)</h3>

<article style="height:400px">
  <canvas id="ageChart"></canvas>
</article>


<table role="grid" style="margin-top:1rem">
  <thead>
    <tr>
      <th>อายุ (ปี)</th>
      <th>จำนวนสมาชิก</th>
    </tr>
  </thead>
  <tbody>
  @php
    $totalAll = 0;
  @endphp

  @foreach($labels as $i => $age)
    @php $cnt = $totals[$i] ?? 0; $totalAll += $cnt; @endphp
    @if($cnt > 0)
      <tr>
        <td>{{ $age }}</td>
        <td>{{ $cnt }}</td>
      </tr>
    @endif
  @endforeach

  @if($totalAll === 0)
    <tr><td colspan="2">— ยังไม่มีข้อมูล —</td></tr>
  @endif
  </tbody>
</table>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json($labels);
const data   = @json($totals);

const ctx = document.getElementById('ageChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: labels,
    datasets: [{
      label: 'จำนวนสมาชิก',
      data: data
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: true },
      title: { display: true, text: 'จำนวนสมาชิกต่ออายุ (0–100 ปี)' },
      tooltip: {
        callbacks: {
          title: items => 'อายุ ' + items[0].label + ' ปี'
        }
      }
    },
    scales: {
      x: {
        title: { display: true, text: 'อายุ (ปี)' },
        ticks: {
          callback: (val, idx) => {
            const label = labels[idx];
            return (label % 5 === 0) ? label : '';
          },
          autoSkip: false,
          maxRotation: 0,
          minRotation: 0
        }
      },
      y: {
        beginAtZero: true,
        title: { display: true, text: 'จำนวนสมาชิก' },
        precision: 0
      }
    }
  }
});
</script>
@endsection

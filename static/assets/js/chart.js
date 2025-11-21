var periods = [];
var males = [];
var females = [];

for (var i = 0; i < jsonData.length; i++) {
  periods.push(jsonData[i].period);
  males.push(jsonData[i].male);
  females.push(jsonData[i].female);
}

// Histogram Chart
var histogramCtx = document.getElementById("histogramChart").getContext("2d");
var histogramChart = new Chart(histogramCtx, {
  type: "bar",
  data: {
    labels: periods,
    datasets: [
      {
        label: "Masculino",
        backgroundColor: "rgba(54, 162, 235, 0.9)",
        data: males,

        borderWidth: 1,
      },
      {
        label: "Femenino",
        data: females,
        backgroundColor: "rgba(255, 99, 132, 0.9)",
        borderWidth: 1,
      },
    ],
  },
  options: {
    scales: {
      y: {
        beginAtZero: true,
      },
    },
  },
});

var periods2 = [];
var males2 = [];
var females2 = [];

for (var i = 0; i < jsonData2.length; i++) {
  periods2.push(jsonData2[i].period);
  males2.push(jsonData2[i].male);
  females2.push(jsonData2[i].female);
}

// Histogram Chart
var histogramCtx = document.getElementById("histogramChart2").getContext("2d");
var histogramChart = new Chart(histogramCtx, {
  type: "bar",
  data: {
    labels: periods2,
    datasets: [
      {
        label: "Masculino",
        backgroundColor: "rgba(54, 162, 235, 0.9)",
        data: males2,

        borderWidth: 1,
      },
      {
        label: "Femenino",
        data: females2,
        backgroundColor: "rgba(255, 99, 132, 0.9)",
        borderWidth: 1,
      },
    ],
  },
  options: {
    scales: {
      y: {
        beginAtZero: true,
      },
    },
  },
});

var municipalities = [];
var counts = [];

for (var i = 0; i < jsonData3.length; i++) {
  municipalities.push(jsonData3[i].name);
  counts.push(jsonData3[i].count);
}

var barCtx = document.getElementById("barChart").getContext("2d");
var barChart = new Chart(barCtx, {
  type: "pie",
  data: {
    labels: municipalities,
    datasets: [
      {
        data: counts,
        backgroundColor: [
          "rgba(80, 90, 255, 0.5)",
          "rgba(190, 100, 200, 0.5)",
          "rgba(255, 99, 132, 0.5)",
          "rgba(54, 162, 235, 0.5)",
          "rgba(255, 206, 86, 0.5)",
          "rgba(75, 192, 192, 0.5)",
          "rgba(153, 102, 255, 0.5)",
          "rgba(255, 159, 64, 0.5)",
          "rgba(201, 203, 207, 0.5)",
          "rgba(100, 102, 255, 0.5)",
          "rgba(130, 120, 200, 0.5)",
        ],
        borderWidth: 2,
      },
    ],
  },
  options: {
    responsive: false,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false,
      },
    },
  },
});
//

var positionNames = [];
var countsp = [];

for (var i = 0; i < jsonData4.length; i++) {
  positionNames.push(jsonData4[i].position);
  countsp.push(jsonData4[i].count_p);
}

var pieCtx = document.getElementById("pieChart").getContext("2d");
var pieChart = new Chart(pieCtx, {
  type: "pie",
  data: {
    labels: positionNames,
    datasets: [
      {
        data: countsp,
        backgroundColor: [
          "rgba(80, 90, 255, 0.5)",
          "rgba(190, 100, 200, 0.5)",
          "rgba(153, 102, 255, 0.5)",
          "rgba(255, 159, 64, 0.5)",
          "rgba(75, 192, 192, 0.5)",
          "rgba(153, 102, 255, 0.5)",
          "rgba(201, 203, 207, 0.5)",
          "rgba(100, 102, 255, 0.5)",
          "rgba(130, 120, 200, 0.5)",
          "rgba(255, 206, 86, 0.5)",
          "rgba(75, 192, 192, 0.5)",
          "rgba(153, 102, 255, 0.5)",
          "rgba(255, 159, 64, 0.5)",
        ],
        borderWidth: 2,
      },
    ],
  },
  options: {
    responsive: false,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false,
      },
    },
  },
});

var educationLevels = [];
var countsl = [];

for (var i = 0; i < jsonData5.length; i++) {
  educationLevels.push(jsonData5[i].edu_level);
  countsl.push(jsonData5[i].count_l);
}

var donutCtx = document.getElementById("donutChart").getContext("2d");
var donutChart = new Chart(donutCtx, {
  type: "doughnut",
  data: {
    labels: educationLevels,
    datasets: [
      {
        data: countsl,
        backgroundColor: [
          "rgba(255, 99, 132, 0.5)",
          "rgba(54, 162, 235, 0.5)",
          "rgba(255, 206, 86, 0.5)",
          "rgba(75, 192, 192, 0.5)",
          "rgba(153, 102, 255, 0.5)",
          "rgba(255, 159, 64, 0.5)",
        ],
        borderWidth: 2,
      },
    ],
  },
  options: {
    responsive: false,
    maintainAspectRatio: false,
    plugins: {
        legend: {
          display: false,
        },
      },
  },
});

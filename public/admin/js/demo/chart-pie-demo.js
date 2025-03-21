// Set new default font family and font color to mimic Bootstrap's default styling
Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
Chart.defaults.global.defaultFontColor = '#858796';

var backgroundColors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];
var hoverBackgroundColors = ['#2e59d9', '#17a673', '#2c9faf', '#f4b619', '#d92f2f'];

// Pie Chart Example
var ctx = document.getElementById("myPieChart");
var myPieChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: categoryLabels,
        datasets: [{
            data: categoryData,
            backgroundColor: backgroundColors.slice(0, categoryLabels.length),
            hoverBackgroundColor: hoverBackgroundColors.slice(0, categoryLabels.length),
            hoverBorderColor: "rgba(234, 236, 244, 1)",
        }],
    },
  options: {
    maintainAspectRatio: false,
    tooltips: {
      backgroundColor: "rgb(255,255,255)",
      bodyFontColor: "#858796",
      borderColor: '#dddfeb',
      borderWidth: 1,
      xPadding: 15,
      yPadding: 15,
      displayColors: false,
      caretPadding: 10,
    },
    legend: {
      display: false
    },
    cutoutPercentage: 65,
  },
});

var legendContainer = document.getElementById('chartLegend');
legendContainer.innerHTML = categoryLabels.map((label, index) => `
    <span class="mr-2">
        <i class="fas fa-circle" style="color: ${backgroundColors[index]};"></i> ${label}
    </span>
`).join('');

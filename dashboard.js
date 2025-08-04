document.addEventListener("DOMContentLoaded", function() {
    // Fetch data from the server (replace this with your own data retrieval)
    // Example data: assume you have retrieved user counts for each month
    const months = ["January", "February", "March", "April", "May", "June"];
    const userCounts = [100, 150, 200, 250, 300, 350];
  
    // Create a line chart
    const ctx = document.getElementById("userCountChart").getContext("2d");
    const userCountChart = new Chart(ctx, {
      type: "line",
      data: {
        labels: months,
        datasets: [
          {
            label: "User Count",
            data: userCounts,
            backgroundColor: "rgba(75, 192, 192, 0.2)",
            borderColor: "rgba(75, 192, 192, 1)",
            borderWidth: 1,
            fill: "origin"
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  });
  
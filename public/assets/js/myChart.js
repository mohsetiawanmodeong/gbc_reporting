$(document).ready(function () {

    $.ajax({
        url: BASE_URL + "home/getData",
        method: "GET",
        dataType: "json",
        success: function(response) {

            const ctx = document.getElementById('barChart').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: response.labels,
                    datasets: [{
                        label: 'Total Machine',
                        data: response.data,
                        backgroundColor: [
                            'rgba(75, 192, 192, 0.85)',   // Command
                            'rgba(255, 205, 86, 0.85)',   // Fleet
                            'rgba(255, 99, 132, 0.85)'    // Unlist
                        ],
                        borderColor: [
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 205, 86, 1)',
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: 'Command / Fleet / Not Yet Set'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

        }
    });

});

$(document).ready(function () {

    $.ajax({
        url: BASE_URL+"home/getData2",
        method: "GET",
        dataType: "json",
        success: function(response) {

            const ctx = document.getElementById('lineChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: response.labels,
                    datasets: [{
                        label: 'Total daily reports',
                        data: response.data,
                        borderColor: 'rgba(255, 159, 64, 1)',
                        backgroundColor: 'rgba(255, 159, 64, 0.2)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(255, 159, 64, 1)'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });

        }
    });

});


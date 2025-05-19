$(function() {
    // Bar Chart example

    var barData = {
        labels: ["Sunday", "Munday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
        datasets: [
            {
                label: "Max",
                backgroundColor: '#3d4545', // '#30C8B3'
                borderColor: "#666",
                setData : 29,
                data: [29, 48, 40, 19, 78, 31, 85]
            },
            {
                label: "Average",
                //backgroundColor:'#84cac6',// 'rgba(26,179,148,0.5)',
                backgroundColor: '#cacd1a', // '#30C8B3'
                borderColor: "#666",
                data: [29, 48, 40, 19, 78, 31, 85]
            },
            {
                label: "Min",
                //backgroundColor:'#84cac6',// 'rgba(26,179,148,0.5)',
                backgroundColor: '#d95c5c', // '#30C8B3'
                borderColor: "#666",
                data: [29, 48, 40, 19, 78, 31, 85]
            }
        ]
    };


    var barOptions = {
        responsive: true,
        maintainAspectRatio: false
    };

    var ctx = document.getElementById("bar_chart").getContext("2d");
    new Chart(ctx, {type: 'bar', data: barData, options:barOptions});

    


});

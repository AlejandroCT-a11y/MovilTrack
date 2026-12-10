Chart.defaults.color = "white";
new Chart(document.getElementById("graficaApps"), {
    type: "bar",
    data: {
        labels: ["TikTok", "WhatsApp", "YouTube", "Classroom", "Word"],
        datasets: [{
            label: "Horas de uso",
            data: [250, 80, 150, 180, 140],
            backgroundColor: "dodgerblue"
        }]
    }
});

new Chart(document.getElementById("graficaProductividad"), {
    type: "pie",
    data: {
        labels: ["Productivas", "No productivas"],
        datasets: [{
            data: [320, 480],
            backgroundColor: ["green", "orange"]
        }]
    }
});
new Chart(document.getElementById("graficaEdades"), {
    type: "bar",
    data: {
        labels: ["12-15", "16-18", "19-25", "26 o más"],
        datasets: [{
            label: "Horas de uso",
            data: [120, 300, 230, 150],
            backgroundColor: "purple"
        }]
    }
});


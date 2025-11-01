// document.addEventListener("DOMContentLoaded", function () {
//     var ctx = document.getElementById('salesChart').getContext('2d');
//     new Chart(ctx, {
//         type: 'doughnut',
//         data: {
//             labels: ['Đã bán', 'Còn lại'],
//             datasets: [{
//                 data: [soldQuantity, Math.max(100 - soldQuantity, 0)],
//                 backgroundColor: ['#2ecc71', '#e74c3c']
//             }]
//         },
//         options: {
//             responsive: true,
//             cutout: '70%',
//         }
//     });
// });

document.addEventListener("DOMContentLoaded", function () {
    let count = 0;
    let counter = document.querySelector(".SoThongKe");

    let interval = setInterval(() => {
        if (count < target) {
            count++;
            counter.textContent = count;
        } else {
            clearInterval(interval);
        }
    }, 50);
});
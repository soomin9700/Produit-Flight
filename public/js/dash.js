// StatDay
const ctxDay = document.getElementById('statDayChart');

if (ctxDay) {
    const jours = statDay.map(item => item.jour);
    const nombres = statDay.map(item => Number(item.nombre_panier));

    new Chart(ctxDay, {
        type: 'bar',

        data: {
            labels: jours,

            datasets: [{
                label: 'Nombre de paniers',
                data: nombres,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}

// StatVenteMois
const ctxVenteMois = document.getElementById('statVenteMoisChart');

if (ctxVenteMois) {
    const mois = statVenteMois.map(item => item.mois);
    const chiffreAffaire = statVenteMois.map(
        item => Number(item.chiffre_affaires)
    );

    new Chart(ctxVenteMois, {
        type: 'bar',

        data: {
            labels: mois,

            datasets: [{
                label: 'Chiffre d’affaires (Ar)',
                data: chiffreAffaire,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}


// StatVenteMois
const ctxProdStat = document.getElementById('prodStatChart');

if (ctxProdStat) {
    const produit = prodStat.map(item => item.produit);
    const quantite_vendue = prodStat.map(
        item => Number(item.quantite_vendue)
    );

    new Chart(ctxProdStat, {
        type: 'bar',

        data: {
            labels: produit,

            datasets: [{
                label: 'Quantité vendue',
                data: quantite_vendue,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}
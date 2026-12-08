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
// const ctxVenteMois = document.getElementById('statVenteMoisChart');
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
// const ctxVenteMois = document.getElementById('statVenteMoisChart');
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

// ==================================
// GRAPHIQUE 1 : DIAGRAMME EN BATONS
// ==================================

// new Chart(document.getElementById('ventesChart'), {

//     type: 'bar',

//     data: {
//         labels: [
//             'Janvier',
//             'Février',
//             'Mars',
//             'Avril',
//             'Mai',
//             'Juin'
//         ],

//         datasets: [{
//             label: 'Chiffre d’affaires (Ar)',

//             data: [
//                 500000,
//                 750000,
//                 400000,
//                 900000,
//                 1200000,
//                 800000
//             ],

//             backgroundColor: 'rgba(54, 162, 235, 0.6)',
//             borderColor: 'rgb(54, 162, 235)',
//             borderWidth: 1
//         }]
//     },

//     options: {
//         responsive: true,

//         scales: {
//             y: {
//                 beginAtZero: true
//             }
//         }
//     }

// });


// // ==================================
// // GRAPHIQUE 2 : PRODUITS VENDUS
// // ==================================

// new Chart(document.getElementById('produitsChart'), {

//     type: 'bar',

//     data: {
//         labels: [
//             'Ordinateur HP',
//             'Souris',
//             'Clavier',
//             'Samsung A15',
//             'Écouteurs'
//         ],

//         datasets: [{
//             label: 'Quantité vendue',

//             data: [12, 35, 20, 18, 27],

//             backgroundColor: [
//                 '#3498db',
//                 '#2ecc71',
//                 '#f1c40f',
//                 '#e67e22',
//                 '#9b59b6'
//             ]
//         }]
//     },

//     options: {
//         responsive: true,

//         scales: {
//             y: {
//                 beginAtZero: true
//             }
//         }
//     }

// });


// // ==================================
// // GRAPHIQUE 3 : DIAGRAMME CIRCULAIRE
// // ==================================

// new Chart(document.getElementById('categoriesChart'), {

//     type: 'doughnut',

//     data: {
//         labels: [
//             'Informatique',
//             'Téléphones',
//             'Accessoires'
//         ],

//         datasets: [{
//             label: 'Répartition des ventes',

//             data: [45, 35, 20],

//             backgroundColor: [
//                 '#3498db',
//                 '#2ecc71',
//                 '#f1c40f'
//             ]
//         }]
//     },

//     options: {
//         responsive: true
//     }

// });
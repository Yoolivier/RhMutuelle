import { afficherChartJs } from './chart.js';

console.log('RhMutuelle : dashboard.js chargé');

/**
 * Initialise les graphiques présents sur la page.
 */
async function initialiserGraphiques() {
    const graphiques = [];

    // Graphique des contrats (administration)
    if (document.getElementById('graphiqueContrats')) {
        graphiques.push(
            afficherChartJs(
                'graphiqueContrats',
                'doughnut',
                '/admin/statistiques/contrats'
            )
        );
    }

    // Graphique des bénéficiaires (administration)
    if (document.getElementById('graphiqueBeneficiaires')) {
        graphiques.push(
            afficherChartJs(
                'graphiqueBeneficiaires',
                'doughnut',
                '/admin/statistiques/beneficiaires'
            )
        );
    }

    // Évolution des cotisations (espace adhérent)
    if (document.getElementById('graphiqueCotisationsAdherent')) {
        graphiques.push(
            afficherChartJs(
                'graphiqueCotisationsAdherent',
                'bar',
                '/mon-espace/statistiques/cotisations'
            )
        );
    }

    // Répartition des cotisations (espace adhérent)
    if (document.getElementById('graphiqueRepartitionAdherent')) {
        graphiques.push(
            afficherChartJs(
                'graphiqueRepartitionAdherent',
                'doughnut',
                '/mon-espace/statistiques/repartition'
            )
        );
    }

    if (graphiques.length === 0) {
        console.log('Aucun graphique à initialiser sur cette page.');
        return;
    }

    await Promise.all(graphiques);

    console.log('Initialisation des graphiques terminée.');
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiserGraphiques, { once: true });
} else {
    initialiserGraphiques();
}

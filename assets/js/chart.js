
/*
 * =========================================
 * RH MUTUELLE - GESTION GÉNÉRIQUE DES GRAPHIQUES
 * =========================================
 */

// Instance de Chart.js chargée une seule fois.
let chartJsInstance = null;

/**
 * Charge Chart.js de manière asynchrone.
 */
export async function chargerChartJs() {
    try {
        if (chartJsInstance) {
            return chartJsInstance;
        }

        const moduleChartJs = await import('chart.js');
        const { Chart, registerables } = moduleChartJs;

        Chart.register(...registerables);
        chartJsInstance = Chart;

        return Chart;

    } catch (erreur) {
        console.error('Erreur de chargement de Chart.js :', erreur);
        return null;
    }
}

/**
 * Fonction générique pour afficher un graphique Chart.js.
 */
export async function afficherChartJs(
    canvasId,
    type,
    url,
    options = {}
) {
    try {
        const Chart = await chargerChartJs();

        if (!Chart) {
            throw new Error('Chart.js est indisponible.');
        }

        const canvas = document.getElementById(canvasId);

        if (!canvas) {
            throw new Error(`Canvas introuvable : ${canvasId}`);
        }

        const reponse = await fetch(url, {
            method: 'GET',
            headers: {
                Accept: 'application/json'
            }
        });

        if (!reponse.ok) {
            throw new Error(`Erreur HTTP : ${reponse.status}`);
        }

        const donnees = await reponse.json();

        console.log(`Données reçues pour ${canvasId} :`, donnees);

        if (
            !donnees ||
            !Array.isArray(donnees.labels) ||
            !Array.isArray(donnees.datasets)
        ) {
            throw new Error('Format JSON invalide pour Chart.js.');
        }

        const aucuneDonnee = donnees.datasets.every(
            dataset => !Array.isArray(dataset.data)
                || dataset.data.length === 0
                || dataset.data.every(valeur => !valeur)
        );

        console.log(`Aucune donnée pour ${canvasId} :`, aucuneDonnee);

        // Affichage d'un message si aucune donnée n'existe.
        if (aucuneDonnee) {
            const graphiqueExistant = Chart.getChart(canvas);

            if (graphiqueExistant) {
                graphiqueExistant.destroy();
            }

            canvas.style.display = 'none';

            const identifiantMessage = canvasId === 'graphiqueContrats'
                ? 'messageContrats'
                : canvasId === 'graphiqueBeneficiaires'
                    ? 'messageBeneficiaires'
                    : null;

            const message = identifiantMessage
                ? document.getElementById(identifiantMessage)
                : null;

            if (message) {
                message.classList.remove('d-none');
            }

            return null;
        }

        // Les données existent : affichage du canvas.
        canvas.style.display = 'block';

        const identifiantMessage = canvasId === 'graphiqueContrats'
            ? 'messageContrats'
            : canvasId === 'graphiqueBeneficiaires'
                ? 'messageBeneficiaires'
                : null;

        if (identifiantMessage) {
            document.getElementById(identifiantMessage)?.classList.add('d-none');
        }

        const graphiqueExistant = Chart.getChart(canvas);

        if (graphiqueExistant) {
            graphiqueExistant.destroy();
        }

        return new Chart(canvas, {
            type,
            data: donnees,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                ...options
            }
        });

    } catch (erreur) {
        console.error(
            `Erreur pour le graphique "${canvasId}" :`,
            erreur
        );

        return null;
    }
}

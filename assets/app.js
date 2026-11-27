
/*
 * =========================================
 * RH MUTUELLE - FICHIER JAVASCRIPT PRINCIPAL
 * =========================================
 */

// Bootstrap CSS.
import 'bootstrap/dist/css/bootstrap.min.css';

// Bootstrap JavaScript.
import 'bootstrap';

// Styles personnalisés RhMutuelle.
import './styles/app.css';
// Validation formulaire
import { validateForm } from './js/form-validation.js';

// Initialisation de la validation du formulaire Adhérent.
document.addEventListener('DOMContentLoaded', () => {
    validateForm('form-adherent');

});

// Fonctions génériques Chart.js.
export {
    chargerChartJs,
    afficherChartJs
} from './js/chart.js';

// Initialisation des graphiques.
import './js/dashboard.js';

// Messages de confirmation.
console.log('RhMutuelle - Bootstrap chargé');
console.log('RhMutuelle - Module Chart.js disponible');

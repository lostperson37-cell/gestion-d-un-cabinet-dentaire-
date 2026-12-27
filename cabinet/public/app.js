// Demande une confirmation avant toute suppression
document.querySelectorAll('[data-confirmer]').forEach(formulaire => {
    formulaire.addEventListener('submit', evenement => {
        if (!confirm(formulaire.dataset.confirmer)) evenement.preventDefault();
    });
});

document.querySelector('#imprimer')?.addEventListener('click', () => window.print());

// Recherche instantanée au-dessus de chaque tableau
document.querySelectorAll('.tableau table').forEach(tableau => {
    if (tableau.rows.length < 6) return;
    const champ = document.createElement('input');
    champ.type = 'search';
    champ.placeholder = 'Filtrer ce tableau';
    champ.addEventListener('input', () => {
        const texte = champ.value.toLowerCase();
        Array.from(tableau.rows).slice(1).forEach(ligne => {
            ligne.hidden = !ligne.textContent.toLowerCase().includes(texte);
        });
    });
    tableau.parentElement.before(champ);
});

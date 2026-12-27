const catalogueEl = document.getElementById('catalogue');
const searchEl = document.getElementById('search');
const messageEl = document.getElementById('message');

let medicamentsData = [];

function showMessage(text, isOk) {
    messageEl.textContent = text;
    messageEl.className = 'msg ' + (isOk ? 'ok' : 'err');
    messageEl.style.display = 'block';
}

function afficherCatalogue(liste) {
    catalogueEl.innerHTML = '';
    if (liste.length === 0) {
        catalogueEl.innerHTML = '<p>Aucun médicament trouvé.</p>';
        return;
    }

    liste.forEach(m => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
            <h3>${m.nom}</h3>
            <p><strong>Catégorie :</strong> ${m.categorie}</p>
            <p>${m.description || ''}</p>
            <p><strong>Prix :</strong> ${m.prix} MRU | <strong>Stock :</strong> ${m.stock}</p>
            ${Number(m.ordonnance) === 1 ? '<span class="badge">Sur ordonnance</span>' : ''}
            <form data-id="${m.id}">
                <input type="text" name="nom_client" placeholder="Votre nom" required>
                <input type="text" name="telephone" placeholder="Téléphone" required>
                <input type="text" name="adresse" placeholder="Adresse" required>
                <input type="number" name="quantite" min="1" max="${m.stock}" value="1" required>
                <button type="submit" ${m.stock <= 0 ? 'disabled' : ''}>
                    ${m.stock <= 0 ? 'Rupture de stock' : 'Commander'}
                </button>
            </form>
        `;

        card.querySelector('form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('medicament_id', m.id);

            const res = await fetch('commendes.php', { method: 'POST', body: formData });
            const data = await res.json();
            showMessage(data.message, data.ok);

            if (data.ok) {
                chargerCatalogue();
            }
        });

        catalogueEl.appendChild(card);
    });
}

async function chargerCatalogue() {
    const res = await fetch('commendes.php');
    medicamentsData = await res.json();
    afficherCatalogue(medicamentsData);
}

searchEl.addEventListener('input', () => {
    const q = searchEl.value.toLowerCase();
    const filtres = medicamentsData.filter(m =>
        m.nom.toLowerCase().includes(q) || m.categorie.toLowerCase().includes(q)
    );
    afficherCatalogue(filtres);
});

chargerCatalogue();
// Fonction pour formater les dates
function formatDate(dateStr) {
	if (!dateStr) return '';
	const parts = dateStr.split('-');
	if (parts.length === 2) {
		const months = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
			'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
		return months[parseInt(parts[1])] + ' ' + parts[0];
	}
	return dateStr;
}
// Fonction pour mettre à jour l'aperçu
function updatePreview() {
	// Infos générales
	document.getElementById('prev-prenom').textContent = document.getElementById('prenom').value || 'Prénom';
	document.getElementById('prev-nom').textContent = document.getElementById('nom').value || 'Nom';

	const titre = document.getElementById('titre_professionnel').value;
	const titreContainer = document.getElementById('prev-titre-container');
	titreContainer.textContent = titre;
	titreContainer.style.display = titre ? 'block' : 'none';

	const email = document.getElementById('email').value;
	const emailSpan = document.getElementById('prev-email');
	emailSpan.textContent = email;
	emailSpan.style.display = email ? 'inline' : 'none';

	const telephone = document.getElementById('telephone').value;
	const telSpan = document.getElementById('prev-telephone');
	telSpan.textContent = telephone ? ' • ' + telephone : '';
	telSpan.style.display = telephone ? 'inline' : 'none';

	const adresse = document.getElementById('adresse').value;
	const adresseSpan = document.getElementById('prev-adresse');
	adresseSpan.textContent = adresse ? ' • ' + adresse : '';
	adresseSpan.style.display = adresse ? 'inline' : 'none';

	const description = document.getElementById('description').value;
	const descContainer = document.getElementById('prev-description-container');
	descContainer.innerHTML = description.replace(/\n/g, '<br>');
	descContainer.style.display = description ? 'block' : 'none';
	// Expériences
	updateExperiences();
	updateFormations();
	updateCompetences();
}
function updateExperiences() {
	const inputs = document.querySelectorAll('input[name="exp_intitule[]"]');
	const experiences = [];
	inputs.forEach((input, i) => {
		if (input.value) {
			const entreprise = document.querySelectorAll('input[name="exp_entreprise[]"]')[i]?.value || '';
			const debut = document.querySelectorAll('input[name="exp_debut[]"]')[i]?.value || '';
			const fin = document.querySelectorAll('input[name="exp_fin[]"]')[i]?.value || '';
			const desc = document.querySelectorAll('textarea[name="exp_description[]"]')[i]?.value || '';

			experiences.push({ intitule: input.value, entreprise, debut, fin, desc });
		}
	});
	const section = document.getElementById('prev-experiences-section');
	const container = document.getElementById('prev-experiences');
	section.style.display = experiences.length > 0 ? 'block' : 'none';
	container.innerHTML = experiences.map(exp => `
		<div style="margin-bottom: 15px;">
			<div style="margin-bottom: 5px;">
				<span style="font-weight: bold; font-size: 15px; color: #333;">${exp.intitule}</span>
			</div>
			<div style="font-size: 12px; color: #888; margin-bottom: 3px;">
				${formatDate(exp.debut)} – ${exp.fin ? formatDate(exp.fin) : 'Actuellement'}
			</div>
			<div style="font-size: 13px; color: #666; font-style: italic; margin-bottom: 5px;">${exp.entreprise}</div>
			${exp.desc ? `<div style="font-size: 13px; color: #555; line-height: 1.5; margin-left: 10px; margin-top: 5px;">${exp.desc.replace(/\n/g, '<br>')}</div>` : ''}
		</div>
	`).join('');
}
function updateFormations() {
	const inputs = document.querySelectorAll('input[name="form_diplome[]"]');
	const formations = [];
	inputs.forEach((input, i) => {
		if (input.value) {
			const etablissement = document.querySelectorAll('input[name="form_etablissement[]"]')[i]?.value || '';
			const debut = document.querySelectorAll('input[name="form_debut[]"]')[i]?.value || '';
			const fin = document.querySelectorAll('input[name="form_fin[]"]')[i]?.value || '';
			const desc = document.querySelectorAll('textarea[name="form_description[]"]')[i]?.value || '';
			formations.push({ diplome: input.value, etablissement, debut, fin, desc });
		}
	});
	const section = document.getElementById('prev-formations-section');
	const container = document.getElementById('prev-formations');
	section.style.display = formations.length > 0 ? 'block' : 'none';
	container.innerHTML = formations.map(form => `
		<div style="margin-bottom: 15px;">
			<div style="margin-bottom: 5px;">
				<span style="font-weight: bold; font-size: 15px; color: #333;">${form.diplome}</span>
			</div>
			<div style="font-size: 12px; color: #888; margin-bottom: 3px;">
				${formatDate(form.debut)} – ${form.fin ? formatDate(form.fin) : 'En cours'}
			</div>
			<div style="font-size: 13px; color: #666; font-style: italic; margin-bottom: 5px;">${form.etablissement}</div>
			${form.desc ? `<div style="font-size: 13px; color: #555; line-height: 1.5; margin-left: 10px; margin-top: 5px;">${form.desc.replace(/\n/g, '<br>')}</div>` : ''}
		</div>
	`).join('');
}
function updateCompetences() {
	const inputs = document.querySelectorAll('input[name="comp_nom[]"]');
	const competences = [];
	inputs.forEach((input, i) => {
		if (input.value) {
			const niveau = document.querySelectorAll('select[name="comp_niveau[]"]')[i]?.value || '';
			competences.push({ nom: input.value, niveau });
		}
	});
	const section = document.getElementById('prev-competences-section');
	const container = document.getElementById('prev-competences');
	section.style.display = competences.length > 0 ? 'block' : 'none';
	container.innerHTML = competences.map(comp => `
		<div style="display: inline-block; background-color: #e7f3ff; color: #0056b3; padding: 8px 12px; border-radius: 20px; font-size: 13px; border: 1px solid #b3d9ff;">
			${comp.nom}
			${comp.niveau ? `<span style="margin-left: 5px; font-size: 11px; color: #666;">${comp.niveau}</span>` : ''}
		</div>
	`).join('');
}
// Ajouter listeners sur tous les champs
function attachListeners() {
	document.querySelectorAll('input, textarea, select').forEach(field => {
		if (!field.hasListener) {
			field.addEventListener('input', updatePreview);
			field.addEventListener('change', updatePreview);
			field.hasListener = true;
		}
	});
}
// Observer pour détecter les ajouts dynamiques
const observer = new MutationObserver(() => {
	attachListeners();
	updatePreview();
});
observer.observe(document.getElementById('exp-container'), { childList: true, subtree: true });
observer.observe(document.getElementById('form-container'), { childList: true, subtree: true });
observer.observe(document.getElementById('comp-container'), { childList: true, subtree: true });
// Templates pour ajouter des éléments
const templates = {
	exp: `<div class="card mb-3 border-start border-primary border-4"><div class="card-body"><div class="row g-3 mb-3"><div class="col-md-6"><input type="text" name="exp_intitule[]" placeholder="Poste" class="form-control" required></div><div class="col-md-6"><input type="text" name="exp_entreprise[]" placeholder="Entreprise" class="form-control" required></div></div><div class="row g-3 mb-3"><div class="col-md-6"><input type="month" name="exp_debut[]" class="form-control" required></div><div class="col-md-6"><input type="month" name="exp_fin[]" class="form-control"></div></div><textarea name="exp_description[]" rows="2" placeholder="Description" class="form-control"></textarea><button type="button" class="btn btn-sm btn-danger mt-2" onclick="this.closest('.card').remove()">✕ Supprimer</button></div></div>`,
	form: `<div class="card mb-3 border-start border-primary border-4"><div class="card-body"><div class="row g-3 mb-3"><div class="col-md-6"><input type="text" name="form_diplome[]" placeholder="Diplôme" class="form-control" required></div><div class="col-md-6"><input type="text" name="form_etablissement[]" placeholder="Établissement" class="form-control" required></div></div><div class="row g-3 mb-3"><div class="col-md-6"><input type="month" name="form_debut[]" class="form-control" required></div><div class="col-md-6"><input type="month" name="form_fin[]" class="form-control"></div></div><textarea name="form_description[]" rows="2" placeholder="Description" class="form-control"></textarea><button type="button" class="btn btn-sm btn-danger mt-2" onclick="this.closest('.card').remove()">✕ Supprimer</button></div></div>`,
	comp: `<div class="card mb-3 border-start border-primary border-4"><div class="card-body"><div class="row g-3"><div class="col-md-6"><input type="text" name="comp_nom[]" placeholder="Compétence" class="form-control" required></div><div class="col-md-6"><select name="comp_niveau[]" class="form-select"><option value="">Sélectionner niveau</option><option value="Débutant">Débutant</option><option value="Intermédiaire">Intermédiaire</option><option value="Avancé">Avancé</option><option value="Expert">Expert</option></select></div></div><button type="button" class="btn btn-sm btn-danger mt-2" onclick="this.closest('.card').remove()">✕ Supprimer</button></div></div>`,
};
function addItem(type) {
	const c = document.getElementById(type + "-container");
	const d = document.createElement("div");
	d.innerHTML = templates[type];
	c.appendChild(d.firstElementChild);
}
// Initialisation
document.addEventListener('DOMContentLoaded', () => {
	attachListeners();
	updatePreview();
});
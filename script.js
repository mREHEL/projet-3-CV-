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

function escapeHtml(value) {
	return value
		.replace(/&/g, '&amp;')
		.replace(/</g, '&lt;')
		.replace(/>/g, '&gt;')
		.replace(/"/g, '&quot;')
		.replace(/'/g, '&#039;');
}

function nl2br(value) {
	return escapeHtml(value).replace(/\n/g, '<br>');
}

function makeFileName() {
	const prenom = document.getElementById('prenom').value.trim();
	const nom = document.getElementById('nom').value.trim();
	const base = `${prenom}-${nom}`.trim() || 'cv';
	const safeName = `${base}`
		.toLowerCase()
		.normalize('NFD')
		.replace(/[\u0300-\u036f]/g, '')
		.replace(/[^a-z0-9]+/g, '-')
		.replace(/^-|-$/g, '');

	return `${safeName || 'cv'}.pdf`;
}

// mettre à jour l'aperçu
function updatePreview() {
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
	descContainer.innerHTML = nl2br(description);
	descContainer.style.display = description ? 'block' : 'none';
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
		<div class="item-cv" style="margin-bottom: 15px;">
			<div style="margin-bottom: 5px;">
				<span style="font-weight: bold; font-size: 15px; color: #333;">${escapeHtml(exp.intitule)}</span>
			</div>
			<div style="font-size: 12px; color: #888; margin-bottom: 3px;">
				${formatDate(exp.debut)} – ${exp.fin ? formatDate(exp.fin) : 'Actuellement'}
			</div>
			<div style="font-size: 13px; color: #666; font-style: italic; margin-bottom: 5px;">${escapeHtml(exp.entreprise)}</div>
			${exp.desc ? `<div style="font-size: 13px; color: #555; line-height: 1.5; margin-left: 10px; margin-top: 5px;">${nl2br(exp.desc)}</div>` : ''}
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
		<div class="item-cv" style="margin-bottom: 15px;">
			<div style="margin-bottom: 5px;">
				<span style="font-weight: bold; font-size: 15px; color: #333;">${escapeHtml(form.diplome)}</span>
			</div>
			<div style="font-size: 12px; color: #888; margin-bottom: 3px;">
				${formatDate(form.debut)} – ${form.fin ? formatDate(form.fin) : 'En cours'}
			</div>
			<div style="font-size: 13px; color: #666; font-style: italic; margin-bottom: 5px;">${escapeHtml(form.etablissement)}</div>
			${form.desc ? `<div style="font-size: 13px; color: #555; line-height: 1.5; margin-left: 10px; margin-top: 5px;">${nl2br(form.desc)}</div>` : ''}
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
		<div class="badge-competence" style="display: inline-block; background-color: #e7f3ff; color: #0056b3; padding: 8px 12px; border-radius: 20px; font-size: 13px; border: 1px solid #b3d9ff;">
			${escapeHtml(comp.nom)}
			${comp.niveau ? `<span style="margin-left: 5px; font-size: 11px; color: #666;">${escapeHtml(comp.niveau)}</span>` : ''}
		</div>
	`).join('');
}
function attachListeners() {
	document.querySelectorAll('input, textarea, select').forEach(field => {
		if (!field.hasListener) {
			field.addEventListener('input', updatePreview);
			field.addEventListener('change', updatePreview);
			field.hasListener = true;
		}
	});
}

const observer = new MutationObserver(() => {
	attachListeners();
	updatePreview();
});
observer.observe(document.getElementById('exp-container'), { childList: true, subtree: true });
observer.observe(document.getElementById('form-container'), { childList: true, subtree: true });
observer.observe(document.getElementById('comp-container'), { childList: true, subtree: true });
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

function printFallback() {
	document.body.classList.add('printing-cv');
	window.print();
	setTimeout(() => document.body.classList.remove('printing-cv'), 300);
}

function collectCvData() {
	const getValue = (selector) => document.querySelector(selector)?.value.trim() || '';
	const getValues = (selector) => [...document.querySelectorAll(selector)].map((field) => field.value.trim());
	const expIntitules = getValues('input[name="exp_intitule[]"]');
	const expEntreprises = getValues('input[name="exp_entreprise[]"]');
	const expDebuts = getValues('input[name="exp_debut[]"]');
	const expFins = getValues('input[name="exp_fin[]"]');
	const expDescriptions = getValues('textarea[name="exp_description[]"]');
	const formDiplomes = getValues('input[name="form_diplome[]"]');
	const formEtablissements = getValues('input[name="form_etablissement[]"]');
	const formDebuts = getValues('input[name="form_debut[]"]');
	const formFins = getValues('input[name="form_fin[]"]');
	const formDescriptions = getValues('textarea[name="form_description[]"]');
	const compNoms = getValues('input[name="comp_nom[]"]');
	const compNiveaux = getValues('select[name="comp_niveau[]"]');

	return {
		nom: getValue('#nom'),
		prenom: getValue('#prenom'),
		titre: getValue('#titre_professionnel'),
		email: getValue('#email'),
		telephone: getValue('#telephone'),
		adresse: getValue('#adresse'),
		description: getValue('#description'),
		experiences: expIntitules
			.map((intitule, i) => ({
				intitule,
				entreprise: expEntreprises[i] || '',
				debut: expDebuts[i] || '',
				fin: expFins[i] || '',
				description: expDescriptions[i] || '',
			}))
			.filter((experience) => experience.intitule),
		formations: formDiplomes
			.map((diplome, i) => ({
				diplome,
				etablissement: formEtablissements[i] || '',
				debut: formDebuts[i] || '',
				fin: formFins[i] || '',
				description: formDescriptions[i] || '',
			}))
			.filter((formation) => formation.diplome),
		competences: compNoms
			.map((nom, i) => ({
				nom,
				niveau: compNiveaux[i] || '',
			}))
			.filter((competence) => competence.nom),
	};
}

function generatePdfWithJsPdf() {
	const jsPdfConstructor = window.jspdf?.jsPDF;

	if (!jsPdfConstructor) {
		printFallback();
		return;
	}

	const data = collectCvData();
	const doc = new jsPdfConstructor({ unit: 'mm', format: 'a4', orientation: 'portrait' });
	const pageWidth = 210;
	const pageHeight = 297;
	const margin = 18;
	const contentWidth = pageWidth - margin * 2;
	const blue = [13, 110, 253];
	const dark = [51, 51, 51];
	const muted = [102, 102, 102];
	const lightMuted = [136, 136, 136];
	let y = 20;

	const ensureSpace = (height) => {
		if (y + height <= pageHeight - margin) {
			return;
		}

		doc.addPage();
		y = margin;
	};

	const addText = (text, x, options = {}) => {
		if (!text) {
			return;
		}

		const fontSize = options.fontSize || 11;
		const lineHeight = options.lineHeight || fontSize * 0.42;
		const maxWidth = options.maxWidth || contentWidth;
		const style = options.style || 'normal';
		const color = options.color || dark;
		const lines = doc.splitTextToSize(text, maxWidth);
		ensureSpace(lines.length * lineHeight + 2);

		doc.setFont('helvetica', style);
		doc.setFontSize(fontSize);
		doc.setTextColor(...color);
		doc.text(lines, x, y);
		y += lines.length * lineHeight;
	};

	const addSectionTitle = (title) => {
		ensureSpace(15);
		y += 6;
		doc.setFont('helvetica', 'bold');
		doc.setFontSize(14);
		doc.setTextColor(...dark);
		doc.text(title, margin, y);
		y += 3;
		doc.setDrawColor(...blue);
		doc.setLineWidth(0.6);
		doc.line(margin, y, pageWidth - margin, y);
		y += 7;
	};

	const addItem = (title, meta, subtitle, description) => {
		ensureSpace(24);
		addText(title, margin, { fontSize: 11, style: 'bold', lineHeight: 5 });
		addText(meta, margin, { fontSize: 9, color: lightMuted, lineHeight: 4 });
		addText(subtitle, margin, { fontSize: 10, style: 'italic', color: muted, lineHeight: 4 });
		addText(description, margin + 3, { fontSize: 10, color: muted, lineHeight: 4.5, maxWidth: contentWidth - 3 });
		y += 4;
	};

	doc.setFillColor(250, 250, 250);
	doc.rect(0, 0, pageWidth, pageHeight, 'F');

	doc.setFont('helvetica', 'bold');
	doc.setFontSize(25);
	doc.setTextColor(...dark);
	doc.text(`${data.prenom} ${data.nom}`.trim(), margin, y);
	y += 9;

	if (data.titre) {
		addText(data.titre, margin, { fontSize: 11, color: muted, lineHeight: 5 });
	}

	const contact = [data.email, data.telephone, data.adresse].filter(Boolean).join('  |  ');
	addText(contact, margin, { fontSize: 10, color: muted, lineHeight: 5 });

	doc.setDrawColor(...blue);
	doc.setLineWidth(0.7);
	doc.line(margin, y + 2, pageWidth - margin, y + 2);
	y += 11;

	if (data.description) {
		doc.setFillColor(249, 249, 249);
		doc.setDrawColor(...blue);
		doc.setLineWidth(0.8);
		doc.line(margin, y - 2, margin, y + 15);
		addText(data.description, margin + 4, { fontSize: 10, color: muted, lineHeight: 4.8, maxWidth: contentWidth - 4 });
		y += 4;
	}

	if (data.experiences.length) {
		addSectionTitle('Expériences professionnelles');
		data.experiences.forEach((experience) => {
			const fin = experience.fin ? formatDate(experience.fin) : 'Actuellement';
			addItem(experience.intitule, `${formatDate(experience.debut)} - ${fin}`, experience.entreprise, experience.description);
		});
	}

	if (data.formations.length) {
		addSectionTitle('Formations');
		data.formations.forEach((formation) => {
			const fin = formation.fin ? formatDate(formation.fin) : 'En cours';
			addItem(formation.diplome, `${formatDate(formation.debut)} - ${fin}`, formation.etablissement, formation.description);
		});
	}

	if (data.competences.length) {
		addSectionTitle('Compétences');
		const competences = data.competences
			.map((competence) => competence.niveau ? `${competence.nom} (${competence.niveau})` : competence.nom)
			.join('  |  ');
		addText(competences, margin, { fontSize: 10, color: [0, 86, 179], lineHeight: 5 });
	}

	doc.save(makeFileName());
}

function exportPdf() {
	const form = document.getElementById('cvForm');

	if (!form.reportValidity()) {
		return;
	}

	const button = document.getElementById('downloadPdfButton');
	const originalText = button.textContent;
	button.disabled = true;
	button.textContent = 'Génération du PDF...';

	try {
		generatePdfWithJsPdf();
	} finally {
		button.disabled = false;
		button.textContent = originalText;
	}
}

document.addEventListener('DOMContentLoaded', () => {
	attachListeners();
	updatePreview();
	document.getElementById('cvForm').addEventListener('submit', (event) => {
		event.preventDefault();
		exportPdf();
	});
});

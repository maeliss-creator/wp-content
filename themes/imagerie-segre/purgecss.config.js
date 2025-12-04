module.exports = {
	content: [ // selection des fichiers à scanner pour detecter les class utilisées
		'./*.html',
		'./*.php',
		'./templates/*.php',
		'./template-parts/*.php',
		'./*.php',
		'./assets/js/*.js'
	],
	css: [ // selection des fichier css à nettoyer
		'./assets/css/*.css'
	],
	safelist: [ // Création d'une safelist -> la premiere ligne est pour garder les class contenant "template" car elles sont généres en php par wordpress (page-template-template-home par exemple)
		/template/,
		/single/,
	]
}

// cmd a executer dans le terminal au niveau du dossier du thème : purgecss --config ./purgecss.config.js --output assets/purged
// il suffit de charger les fichier css du dossier "purged" et non plus css
//pour exclure une partie d'un fichier ->
/* purgecss start ignore */
/* purgecss end ignore */
# Frontend 3T Manager Copilot

Ce dossier contient le socle React, TypeScript, Vite et Tailwind CSS de 3T Manager Copilot.

Le développement des interfaces métier n'est pas encore commencé. Les templates Google Stitch existants doivent être conservés et intégrés ultérieurement sans modification destructive.

## Versions vérifiées

- Node.js 24.13.1
- npm 11.8.0
- React 19.3.1
- Vite 7.3.8
- TypeScript 5.9.3
- Tailwind CSS 4.3.5

## Commandes

```powershell
npm install
npm run dev
npm run typecheck
npm run lint
npm run test
npm run build
```

Vite utilise `--configLoader runner` dans les scripts afin de fonctionner correctement dans l'environnement Windows contrôlé. L'API est configurée par `.env` à partir de `.env.example` et pointe vers Laravel sur `http://localhost:8000/api/v1`.

## Résultats de l'initialisation

- `npm install` : réussi, 553 paquets ajoutés ; npm signale 6 vulnérabilités d'audit à examiner ultérieurement.
- `npm run typecheck` : réussi.
- `npm run lint` : réussi.
- `npm run test` : réussi, 1 test.
- `npm run build` : réussi.
- `npm run dev` : serveur vérifié sur `http://127.0.0.1:5173/`, HTTP 200.

Aucune interface métier, donnée métier, intégration IA ou modification du backend Laravel n'a été ajoutée dans cette phase.

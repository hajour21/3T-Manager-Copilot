# Dépannage

| Symptôme | Vérification |
|---|---|
| Port 5173/8101 déjà utilisé | `Get-NetTCPConnection -LocalPort 5173,8101`; arrêter l'ancien processus ou utiliser le port configuré |
| Service IA indisponible | `docker compose logs ai-service`; vérifier `ollama list` et `OLLAMA_BASE_URL` |
| 401/419 | appeler CSRF, conserver cookies, vérifier origine et session Sanctum |
| Ancienne réponse affichée | nouvelle conversation puis `Ctrl+Shift+R` |
| Base vide | vérifier volumes et scripts init ; ne pas réimporter sans sauvegarde |
| 504 Vite | supprimer seulement le cache Vite local puis relancer ; vérifier ressources Docker |

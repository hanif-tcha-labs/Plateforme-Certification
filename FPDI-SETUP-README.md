# Installation et utilisation de FPDI pour la génération de certificats

## ✅ Installation effectuée

Les dépendances suivantes ont été installées via Composer :
- **setasign/fpdi** (v2.6.7) - Manipulation de PDFs existants
- **setasign/fpdf** (v1.8.6) - Base FPDF requise par FPDI

## 📁 Fichiers créés/modifiés

### Service
- **`app/Services/CertificateGenerator.php`** - Service pour générer les certificats avec FPDI

### Contrôleur
- **`app/Http/Controllers/Admin/EvaluationController.php`** - Modifié pour utiliser le service

### Commandes Artisan
- **`app/Console/Commands/TestCertificateGeneration.php`** - Commande de test


## 🚀 Utilisation

### Test rapide via Artisan
```bash
# Test avec la première certification trouvée
php artisan test:generate-certificate

# Test avec une certification spécifique
php artisan test:generate-certificate --certification-id=1
```


## ⚙️ Template PDF

**Fichier utilisé**: `public/certifications/template-a-utiliser.pdf`


## 📊 Vérification du fonctionnement

### Via Artisan Command
```bash
php artisan test:generate-certificate
```

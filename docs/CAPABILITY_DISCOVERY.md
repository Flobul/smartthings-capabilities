# Capacités constructeur et découverte complémentaire

## Ce qui est inclus

Les fichiers de `json/` restent des définitions SmartThings réelles, pas des
schémas déduits d'un nom de capacité. Le complément public provient du dépôt
GitHub `pySmartThings/capabilities`, au commit
`0c2b03fe775be8b2717234d83a66cd96f90c28aa`.

L'import initial a validé 935 définitions dans cette source, dont 653 avec un
namespace non standard. Il a ajouté 478 définitions absentes et n'a pas remplacé
les 175 définitions non standard déjà présentes. Aucune définition standard
existante n'a été remplacée.

`public_capabilities_sources.json` conserve le commit source, le chemin et
l'empreinte SHA-256 du **fichier source** pour chaque capacité examinée. Pour une
entrée `existing`, cette empreinte n'affirme pas que le fichier local est
identique à celui de la source. Pour une entrée `imported`, elle permet de
vérifier exactement le fichier ajouté.

Les identifiants sont aussi ajoutés à `extra_capabilities_fix.json` et aux listes
manuelles des deux scénarios Jeedom. Les scénarios restent autonomes : ils ne
nécessitent pas les scripts Python. Leur récupération manuelle vise la version 1,
comme auparavant. Le workflow Python utilise les versions explicitement déclarées.

## Découverte automatique dans le workflow

Le workflow `Generate capabilities` :

1. Récupère toutes les pages du catalogue API `/v1/capabilities`.
2. Fusionne ce catalogue avec `extra_capabilities_fix.json`.
3. Parcourt `/v1/devices`, tous les composants et toutes les pages pour ajouter
   les capacités réellement déclarées par les appareils du compte.
4. Déduplique les identifiants et retient la version déclarée la plus élevée,
   car le format de stockage du dépôt prévoit un seul fichier par identifiant.
5. Télécharge définition, présentation et traductions FR/EN pour cette version.
6. Conserve les fichiers existants lorsque la ressource est inaccessible ou en
   erreur. Une réponse invalide ne doit jamais devenir un JSON de capacité.
7. Publie les listes et le rapport de téléchargement dans l'artefact
   `capability-discovery`. Le mécanisme existant de PR garde la validation humaine.

La découverte des appareils nécessite les droits de lecture des appareils.
Si ces droits manquent, le workflow signale un avertissement et conserve le
catalogue déjà fusionné avec les capacités explicites. Une erreur de catalogue
ou de téléchargement autre qu'une ressource interdite/inexistante fait échouer
l'étape au lieu de produire des PR à partir d'une collecte incomplète.

Le jeton passe uniquement par `SMARTTHINGS_TOKEN`, pas par un argument de
commande. Les rapports contiennent les identifiants de capacité, versions,
statuts et codes HTTP, jamais les noms/identifiants des appareils ni le jeton.
Les redirections HTTP et les pages suivantes hors du serveur officiel sont
refusées. Les requêtes sont en lecture seule et bornées par un délai.

Exécution locale, avec le jeton déjà fourni dans l'environnement :

```sh
python3 scripts/discover_capabilities.py \
  --from-catalog --extras extra_capabilities_fix.json \
  --output discovered_capabilities.json

python3 scripts/discover_capabilities.py \
  --catalog discovered_capabilities.json --extras extra_capabilities_fix.json \
  --from-devices --output discovered_capabilities.json

python3 scripts/download_capabilities.py \
  --registry discovered_capabilities.json --directory json \
  --report capability_download_report.json
```

Ne pas lancer ces commandes sur une instance de production pour un simple test.
La collecte locale de JSON ne crée pas de commandes dans un équipement Jeedom.
Leur utilisation par le plugin dépend ensuite de la mise à jour de son catalogue.

## Libellés et compatibilité

`smartthings.translate.php` complète `enums` et `cmdName` à partir des définitions
importées, y compris les commandes à argument enum binaire utilisées comme deux
commandes distinctes par le mécanisme existant. Les traductions déjà présentes
sont conservées, y compris dans les groupes dupliqués historiques.

Quand un libellé français n'est pas disponible, le libellé technique de la
source est conservé dans `__()` : ce n'est pas une traduction française validée.
L'import ajoute 696 valeurs d'enum et 1 491 noms de commande/attribut manquants.
Il ne complète pas automatiquement les traductions des capacités découvertes
à l'avenir ; le vérificateur de traductions existant continue de préparer les
ajouts à examiner.

## Limites connues

Aucune définition publique n'a été trouvée lors de la recherche GitHub exacte
pour ces trois capacités signalées par un appareil :

- `samsungce.airConditionerReserveRuleSets`
- `samsungce.airDeviceOptionCodes`
- `samsungce.absenceMonitoring`

Leurs identifiants restent dans le registre pour tenter la récupération avec le
compte de l'utilisateur. Aucun fichier JSON factice n'est créé. Un HTTP 403/404
signifie que la collecte n'a pas pu obtenir la ressource ; cela ne prouve pas
l'absence de la capacité sur l'appareil.

GitHub ne peut pas garantir un inventaire exhaustif. Les schémas privés ou non
accessibles au jeton restent inconnus. La découverte des appareils complète
le catalogue, mais ne contourne pas les restrictions de visibilité de l'API.

Les appels SmartThings authentifiés et le workflow distant doivent être validés
sur le compte cible avant d'annoncer un fonctionnement en production.

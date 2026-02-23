# 🚲 SymfoPop - Plataforma de Compravenda de Segona Mà

Aquest projecte és una aplicació web desenvolupada amb **Symfony 6/7**, PHP i Twig, que simula un mercat de segona mà d'usuaris (estil Wallapop).

## 🚀 Característiques principals
* **Autenticació:** Sistema de registre i login d'usuaris amb contrasenyes encriptades.
* **CRUD Complet:** Els usuaris poden publicar, editar i esborrar els seus propis productes.
* **Seguretat:** Control d'accés (només el propietari pot editar/esborrar el seu anunci).
* **Catàleg públic:** Qualsevol visitant pot veure els productes i utilitzar el cercador.
* **Dades de prova (Fixtures):** Generació automàtica d'usuaris i productes falsos per provar l'aplicació.

## 🛠️ Instruccions d'Instal·lació

Segueix aquests passos per fer funcionar el projecte en un entorn local (requereix PHP, Composer i XAMPP/MySQL):

**1. Clonar el repositori i instal·lar dependències**
\`\`\`bash
git clone <URL_DEL_TEU_REPOSITORI>
cd symfopop
composer install
\`\`\`

**2. Configurar la Base de Dades**
Crea un fitxer `.env` a l'arrel del projecte copiant l'estructura de `.env.example`. Assegura't de configurar la teva connexió a MySQL a la variable `DATABASE_URL`.

**3. Crear la base de dades i executar les migracions**
\`\`\`bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
\`\`\`

**4. Carregar les dades de prova (Fixtures)**
Per tenir usuaris i productes des del primer moment, executa:
\`\`\`bash
php bin/console doctrine:fixtures:load
\`\`\`
*(Nota: Tots els usuaris generats tenen la contrasenya: `123456`)*

**5. Iniciar el servidor local**
\`\`\`bash
symfony serve -d
\`\`\`
Obre el teu navegador i visita `http://localhost:8000`.
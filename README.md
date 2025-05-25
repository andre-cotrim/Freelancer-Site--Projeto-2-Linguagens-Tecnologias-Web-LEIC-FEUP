# ltw01g01

## Features

**User:**
- [x] Register a new account.
- [x] Log in and out.
- [x] Edit their profile, including their name, username, password, and email.

**Freelancers:**
- [x] List new services, providing details such as category, pricing, delivery time, and service description, along with images or videos.
- [x] Track and manage their offered services.
- [x] Respond to inquiries from clients regarding their services and provide custom offers if needed.
- [ ] Mark services as completed once delivered.

**Clients:**
- [x] Browse services using filters like category, price, and rating.
- [x] Engage with freelancers to ask questions or request custom orders.
- [ ] Hire freelancers and proceed to checkout (simulate payment process).
- [x] Leave ratings and reviews for completed services.

**Admins:**
- [x] Elevate a user to admin status.
- [x] Introduce new service categories and other pertinent entities.
- [ ] Oversee and ensure the smooth operation of the entire system.

**Extra:**
- [ ] Something else.

## Running

    sqlite3 database/database.db < database/database.sql
    php -S localhost:9000

## Credentials

andre:
Admin:
- [x] Introduce new service categories and ->other pertinent entities.<-
- [x] admin profile
=======
- admin@admin.admin/admin
- freelancer@freelancer.freelancer/freelancer
- user@user.user/user


- definir variaveis para css?
- repopular totalmente base de dados e finalizar database.sql
- ver se nos serviços, orders, ... aparecem todos os detalhes que queremos
- retirar todos as unidades px
- Sempre que se dá draw de uma imagem verificar se o ficheiro existe, senão usar default
- Trocar todos os emojis por carachter entities

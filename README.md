lourenço:
botao para trocar my orders - DONE
adicionar profile pics- DONE
fotos - DONE
acabar a order - DONE

kiko:
- [x] botao para comprar e negociar  
- [x] Leave ratings and reviews for completed services.  
- [ ] falta comentarios **-> Comentários não é o mesmo que reviews?**  
- [x] pesquisa e filtros com ajax/json chinock - For asynchronous web page updates.  
- [x] Browse services using filters like category, price, and rating - substituir botões debaixo do header  
- [x] novas navbar - sem categorias e pesquisa; sem categorias  
- [ ] corrigir pixeis para rem e ems **-> É suposto eu mudar todos os css?**  
- [ ] corrigir navbars certas nas paginas **-> ????? todas as navbars estam corretas menos nas páginas "Admin Services, Admin Users e Profile" presumo que o problem n seja da navbar :/**  
  



base de dados para delete user,apagar categorias-> usar on cascade delete
despromover admins?
nao poder apagar admins?

definir variaveis para css?
uniformizar css
css dinamico
definir imagens de fundo e imagens overall site
repopular totalmente base de dados e finalizar database.sql
ver se nos serviços, orders, ... aparecem detalhes que queremos
retirar todos as unidades px

# ltw01g01

## Features

**User:**
- [x] Register a new account.
- [ ] Log in and out.
- [x] Edit their profile, including their name, username, password, and email.

**Freelancers:**
- [ ] List new services, providing details such as category, pricing, delivery time, and service description, along with images or videos.
- [x] Track and manage their offered services.
- [x] Respond to inquiries from clients regarding their services and provide custom offers if needed.
- [x] Mark services as completed once delivered.

**Clients:**
- [ ] Browse services using filters like category, price, and rating.
- [ ] Engage with freelancers to ask questions or request custom orders.
- [ ] Hire freelancers and proceed to checkout (simulate payment process).
- [ ] Leave ratings and reviews for completed services.

**Admins:**
- [ ] Elevate a user to admin status.
- [ ] Introduce new service categories and other pertinent entities.
- [ ] Oversee and ensure the smooth operation of the entire system.

**Extra:**
- [ ] Something else.

## Running

    sqlite3 database/database.db < database/database.sql
    php -S localhost:9000

## Credentials

- admin/p4s5w0rd
- johndoe/1234

meter o desconto, ou seja "x€ below normal price", só se x>0
Na order meter tipo "negociar" em vez de ser só confirm purchase
<<<<<<< HEAD

=======
Sempre que se dá draw de uma imagem verificar se o ficheiro existe, senão usar default
Trocar todos os emojis por carachter entities
>>>>>>> 6a2333a5fa33c26b03ec748a135e143ea465a214

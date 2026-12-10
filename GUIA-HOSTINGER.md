# Salud Odontologia · entrega na Hostinger com CouchCMS

Pacote: pasta `public_html/` (site + painel CouchCMS já com todo o conteúdo do site aprovado).
Painel: `seudominio/couch/` · Idioma do painel: português.

## 1. Banco de dados (hPanel)

| Passo | Onde | O que fazer |
|---|---|---|
| 1 | hPanel › Sites › Painel › Bancos de dados › MySQL | Criar banco. Anotar **nome do banco**, **usuário** e **senha** (a Hostinger adiciona um prefixo tipo `u123456789_`) |
| 2 | mesma tela | Conferir que o usuário ficou vinculado ao banco |

## 2. Configurar antes de subir

Abrir `public_html/couch/config.php` e trocar:

| Linha | Valor |
|---|---|
| `K_DB_NAME` | nome do banco, com prefixo |
| `K_DB_USER` | usuário do banco, com prefixo |
| `K_DB_PASSWORD` | senha do banco |
| `K_EMAIL_TO` | seu e-mail (recuperação de senha do painel) |
| `K_SITE_OFFLINE` | deixar **1** até o pagamento da 2ª parcela |

## 3. Upload

1. hPanel › Gerenciador de arquivos › `public_html/`.
2. Apagar o que a Hostinger cria por padrão (`default.php`, `index.html`).
3. Enviar o conteúdo da pasta `public_html/` do pacote (melhor: compactar em .zip, enviar e usar "Extrair"). Os vídeos somam cerca de 135 MB.
4. Conferir que `.htaccess` subiu (arquivo oculto).
5. Versão do PHP: 8.1 ou superior (hPanel › Avançado › Configuração do PHP).

## 4. Instalar o painel

1. Abrir `seudominio/couch/` (ou o domínio temporário da Hostinger).
2. Preencher o formulário: usuário **nzila** (super admin, seu), e-mail e senha forte. Clicar em Install.
3. O instalador importa sozinho todo o conteúdo do site (arquivo `couch/install-ex.php`).
4. Depois de instalado, apagar `couch/install-ex.php` pelo Gerenciador de arquivos.
5. Entrar no painel e conferir se **Página inicial** abre com todos os textos e fotos.

## 5. Usuário da clínica

Painel › Usuários › Adicionar:

| Campo | Valor |
|---|---|
| Usuário | `salud` (ou o nome que a clínica preferir) |
| Nível de acesso | **Administrador** |
| E-mail | e-mail da clínica (recupera a senha sozinha) |

O super admin (`nzila`) fica só com você, conforme a cláusula 4.1.

## 6. Acesso restrito até o pagamento (cláusula 4.2)

Com `K_SITE_OFFLINE = 1`, o público vê "Site em manutenção". Quem está logado no painel vê o site normal, então a clínica consegue conferir e editar antes da publicação.

## 7. Publicação (cláusula 4.3, até 3 dias úteis após a quitação)

| Passo | O que fazer |
|---|---|
| 1 | Apontar o domínio final para a Hostinger e ativar o SSL |
| 2 | `couch/config.php`: `K_SITE_OFFLINE` para **0** e ativar `K_SITE_URL` com o domínio (`https://dominio/`) |
| 3 | `.htaccess`: tirar o `#` das 3 linhas de HTTPS obrigatório |
| 4 | Google Search Console: cadastrar o domínio |
| 5 | Avaliações automáticas: criar `api/config.php` a partir de `api/config.example.php` com a chave da API do Google e o Place ID |

## 8. O que a clínica edita no painel

| Grupo | Campos |
|---|---|
| 1. Contato e dados gerais | WhatsApp (todos os botões), Instagram, Facebook, endereço, CEP, responsável técnica |
| 2. Abertura | título (2 linhas), cidade, frase que corre, etiquetas, botão |
| 3. Odontologia sem medo | título, texto grande, frases de pacientes (adicionar e remover) |
| 4. Números | anos, implantes, quarto número |
| 5. Depoimentos em vídeo | textos e títulos da seção |
| 6. Tratamentos | para cada um dos 6: nome, frase do card, texto do painel, foto |
| 7. Dra. Sâmya e clínica | foto, cargo, apresentação, frase, texto da clínica, prêmios, **fotos do carrossel** (adicionar, remover, reordenar arrastando) |
| 8. Teste rápido | título e texto |
| 9. Avaliações do Google | título, **quantidade de avaliações** (vale para o site inteiro), link |
| 10. Dúvidas frequentes | perguntas e respostas (adicionar, remover, reordenar) |
| 11. Como chegar | título, horário |
| 12. Convite final | textos |
| 13. Rodapé | texto e frase final |
| 14. Google | título da aba e descrição |

Regra de destaque: palavra entre `*asteriscos*` sai em itálico dourado (ex.: `através do *sorriso*`).

Fica fixo (mudança pelo contrato, item 7.1): layout, cores, animações, vídeos, teste rápido (perguntas e resultados), casos clínicos dentro dos tratamentos.

Fotos: o painel reduz automaticamente para no máximo 1600 px. Carrossel fica melhor com fotos verticais 3:4.

## 9. Roteiro do treinamento (até 1h, item f)

| Tempo | Conteúdo |
|---|---|
| 5 min | Entrar no painel, trocar a senha, recuperar senha pelo e-mail |
| 10 min | Mapa dos 14 grupos e onde cada um aparece no site (abrir o site ao lado) |
| 10 min | Editar um texto, usar o `*destaque*`, Salvar, conferir no site |
| 10 min | Trocar uma foto (tratamento e Dra.) |
| 10 min | Carrossel da clínica: adicionar, remover, arrastar para reordenar |
| 5 min | Dúvidas frequentes: adicionar e reordenar |
| 5 min | Atualizar quantidade de avaliações e WhatsApp |
| 5 min | O que é fixo e como pedir alteração (item 7.1) |

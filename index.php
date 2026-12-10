<?php require_once( 'couch/cms.php' ); ?>
<cms:template title='Página inicial' order='1'>
  <cms:editable name='g_geral' label='1. Contato e dados gerais' type='group' order='1' />
  <cms:editable name='g_hero' label='2. Abertura (topo)' type='group' order='2' />
  <cms:editable name='g_medo' label='3. Odontologia sem medo' type='group' order='3' />
  <cms:editable name='g_num' label='4. Números' type='group' order='4' />
  <cms:editable name='g_dep' label='5. Depoimentos em vídeo' type='group' order='5' />
  <cms:editable name='g_trat' label='6. Tratamentos' type='group' order='6' />
  <cms:editable name='g_dra' label='7. Dra. Sâmya e clínica' type='group' order='7' />
  <cms:editable name='g_quiz' label='8. Teste rápido' type='group' order='8' />
  <cms:editable name='g_aval' label='9. Avaliações do Google' type='group' order='9' />
  <cms:editable name='g_faq' label='10. Dúvidas frequentes' type='group' order='10' />
  <cms:editable name='g_local' label='11. Como chegar' type='group' order='11' />
  <cms:editable name='g_conv' label='12. Convite final' type='group' order='12' />
  <cms:editable name='g_rod' label='13. Rodapé' type='group' order='13' />
  <cms:editable name='g_seo' label='14. Google (título e descrição)' type='group' order='14' />
  <cms:editable name='wa' label='WhatsApp (com DDD)' type='text' group='g_geral' desc='Todos os botões de agendar usam este número'>(22) 99209-6463</cms:editable>
  <cms:editable name='instagram' label='Link do Instagram' type='text' group='g_geral' desc='Endereço completo, ex.: https://instagram.com/...'></cms:editable>
  <cms:editable name='facebook' label='Link do Facebook' type='text' group='g_geral'></cms:editable>
  <cms:editable name='endereco' label='Endereço (linha 1)' type='text' group='g_geral'>R. Dr. Ernesto Brasílio, 74, Salas 202 e 601</cms:editable>
  <cms:editable name='bairro' label='Endereço (linha 2)' type='text' group='g_geral'>Centro, Nova Friburgo, RJ</cms:editable>
  <cms:editable name='cep' label='CEP' type='text' group='g_geral'>28610-120</cms:editable>
  <cms:editable name='cro' label='Responsável técnica' type='text' group='g_geral'>Dra. Sâmya Saib, CRO-RJ 32083</cms:editable>
  <cms:editable name='hero_l1' label='Título, linha 1' type='text' group='g_hero'>Transformando vidas</cms:editable>
  <cms:editable name='hero_l2' label='Título, linha 2' type='text' group='g_hero' desc='Use *asteriscos* para a palavra em destaque'>através do *sorriso*</cms:editable>
  <cms:editable name='hero_local' label='Cidade' type='text' group='g_hero'>Nova Friburgo, RJ</cms:editable>
  <cms:editable name='hero_faixa' label='Frase que corre na tela' type='text' group='g_hero'>22 anos cuidando de cada sorriso</cms:editable>
  <cms:editable name='hero_tags' label='Etiquetas (separe com vírgula)' type='text' group='g_hero'>Implantes, Prótese Protocolo, Lentes e Facetas</cms:editable>
  <cms:editable name='hero_btn' label='Texto do botão' type='text' group='g_hero'>Agendar avaliação</cms:editable>
  <cms:editable name='medo_titulo' label='Título' type='text' group='g_medo' desc='Use *asteriscos* para a palavra em destaque'>Odontologia *sem medo*</cms:editable>
  <cms:editable name='medo_texto' label='Texto grande' type='textarea' height='90' group='g_medo' desc='As duas últimas palavras ganham o traço de caneta'>Mais do que cuidar de sorrisos, acolhemos histórias. E nosso acolhimento encontra a mais alta tecnologia para transformar cada sorriso.</cms:editable>
  <cms:repeatable name='medo_frases' label='Frases de pacientes' group='g_medo' order='3'>
    <cms:editable name='frase' label='Frase' type='textarea' height='60' />
    <cms:editable name='nome' label='Nome' type='text' />
  </cms:repeatable>
  <cms:editable name='anos' label='Anos de Odontologia' type='text' group='g_num'>22</cms:editable>
  <cms:editable name='implantes_mil' label='Implantes realizados (em mil)' type='text' group='g_num'>10</cms:editable>
  <cms:editable name='num_sedacao' label='Quarto número, título' type='text' group='g_num'>Sedação</cms:editable>
  <cms:editable name='num_sedacao_txt' label='Quarto número, texto' type='text' group='g_num'>inalatória, opção para mais conforto</cms:editable>
  <cms:editable name='dep_selo' label='Texto pequeno acima do título' type='text' group='g_dep'>Depoimentos reais</cms:editable>
  <cms:editable name='dep_titulo' label='Título' type='text' group='g_dep' desc='Use *asteriscos* para a palavra em destaque'>Quem passou pela Salud *conta como foi*</cms:editable>
  <cms:editable name='dep_titulo2' label='Título da roda de vídeos' type='text' group='g_dep' desc='Use *asteriscos* para a palavra em destaque'>Nas palavras de *quem passou por aqui*</cms:editable>
  <cms:editable name='trat_titulo' label='Título' type='text' group='g_trat'>Tratamentos</cms:editable>
  <cms:editable name='trat_texto' label='Texto de apoio' type='textarea' height='90' group='g_trat'>Várias especialidades na mesma clínica, com planejamento personalizado para cada paciente.</cms:editable>
  <cms:editable name='dra_foto' label='Foto da Dra.' type='image' group='g_dra' width='1600' height='1600' enforce_max='1' quality='85' desc='Foto vertical (4:5)' />
  <cms:editable name='dra_cargo' label='Cargo' type='text' group='g_dra'>Fundadora e responsável técnica · CRO-RJ 32083</cms:editable>
  <cms:editable name='dra_bio' label='Apresentação' type='textarea' height='90' group='g_dra'>Trabalho com Odontologia há 22 anos e fundei a Salud para cuidar de cada paciente com seriedade e carinho. Além da clínica, sou pianista, e levo da música a atenção aos detalhes.</cms:editable>
  <cms:editable name='dra_frase' label='Frase em destaque' type='textarea' height='90' group='g_dra'>Que o seu trabalho revele a sua competência, mas que a forma como você cuida das pessoas revele a presença de Deus em você. Excelência é fazer bem o trabalho. A grandeza é fazer o bem às pessoas.</cms:editable>
  <cms:editable name='clin_titulo' label='Clínica, título' type='text' group='g_dra'>Uma clínica pensada para o seu conforto</cms:editable>
  <cms:editable name='clin_texto' label='Clínica, texto' type='textarea' height='90' group='g_dra'>Várias especialidades no mesmo lugar, em um ambiente acolhedor e com tecnologia para planejar cada etapa do seu tratamento.</cms:editable>
  <cms:repeatable name='premios' label='Prêmios' group='g_dra' order='20'>
    <cms:editable name='premio' label='Prêmio' type='text' />
    <cms:editable name='detalhe' label='Detalhe (entidade, ano)' type='text' />
  </cms:repeatable>
  <cms:repeatable name='fotos_clinica' label='Fotos da clínica (carrossel)' group='g_dra' order='21' desc='Arraste para mudar a ordem. Fotos verticais (3:4) ficam melhores.'>
    <cms:editable name='foto' label='Foto' type='image' width='1200' height='1600' enforce_max='1' quality='85' show_preview='1' preview_height='120' />
  </cms:repeatable>
  <cms:editable name='quiz_titulo' label='Título' type='text' group='g_quiz'>Descubra o tratamento ideal para o seu sorriso</cms:editable>
  <cms:editable name='quiz_texto' label='Texto' type='text' group='g_quiz'>Leva 1 minuto. No fim, você envia as respostas pelo WhatsApp.</cms:editable>
  <cms:editable name='aval_titulo' label='Título' type='text' group='g_aval'>Quem avalia a Salud no Google</cms:editable>
  <cms:editable name='aval_qtd' label='Quantidade de avaliações' type='text' group='g_aval' desc='Atualize quando quiser. Aparece em todo o site.'>265</cms:editable>
  <cms:editable name='aval_link' label='Link das avaliações no Google' type='text' group='g_aval'>https://www.google.com/maps/search/?api=1&query=Salud+Odontologia+Nova+Friburgo</cms:editable>
  <cms:editable name='faq_titulo' label='Título' type='text' group='g_faq'>Dúvidas frequentes</cms:editable>
  <cms:repeatable name='faq' label='Perguntas' group='g_faq' order='2' stacked_layout='1'>
    <cms:editable name='pergunta' label='Pergunta' type='text' />
    <cms:editable name='resposta' label='Resposta' type='textarea' height='80' />
  </cms:repeatable>
  <cms:editable name='local_titulo' label='Título' type='text' group='g_local'>Como chegar</cms:editable>
  <cms:editable name='local_horario' label='Horário' type='text' group='g_local'>Atendimento com hora marcada.</cms:editable>
  <cms:editable name='conv_selo' label='Texto pequeno acima do título' type='text' group='g_conv'>Agende sua avaliação</cms:editable>
  <cms:editable name='conv_titulo' label='Título' type='text' group='g_conv' desc='Use *asteriscos* para a palavra em destaque'>O próximo capítulo da sua história pode começar com um *novo sorriso*</cms:editable>
  <cms:editable name='conv_texto' label='Texto' type='textarea' height='90' group='g_conv'>Atendimento com hora marcada. Fale com a equipe pelo WhatsApp e escolha o melhor horário para você.</cms:editable>
  <cms:editable name='rod_texto' label='Texto abaixo do logo' type='text' group='g_rod'>Clínica odontológica em Nova Friburgo. 22 anos cuidando de cada sorriso.</cms:editable>
  <cms:editable name='rod_frase' label='Frase final' type='text' group='g_rod' desc='Use *asteriscos* para a palavra em destaque'>Nós acreditamos que podemos transformar o seu mundo através do *sorriso*.</cms:editable>
  <cms:editable name='seo_titulo' label='Título na aba e no Google' type='text' group='g_seo'>Salud Odontologia | Clínica odontológica em Nova Friburgo</cms:editable>
  <cms:editable name='seo_desc' label='Descrição no Google' type='textarea' height='90' group='g_seo'>Implantes, prótese protocolo, lentes e facetas e clínica geral em Nova Friburgo. Atendimento com calma, sedação inalatória e nota 5,0 no Google.</cms:editable>
  <cms:editable name='t_implantes_nome' label='01. Implantes: nome' type='text' group='g_trat'>Implantes</cms:editable>
  <cms:editable name='t_implantes_curto' label='01. Implantes: frase do card' type='text' group='g_trat'>Para repor um ou mais dentes perdidos.</cms:editable>
  <cms:editable name='t_implantes_texto' label='01. Implantes: texto do painel' type='textarea' height='90' group='g_trat' desc='Vazio mantém o texto atual do site' />
  <cms:editable name='t_implantes_foto' label='01. Implantes: foto do card' type='image' group='g_trat' width='1600' height='1600' enforce_max='1' quality='85' desc='Vazio mantém a foto atual' />
  <cms:editable name='t_protocolo_nome' label='02. Prótese Protocolo: nome' type='text' group='g_trat'>Prótese Protocolo</cms:editable>
  <cms:editable name='t_protocolo_curto' label='02. Prótese Protocolo: frase do card' type='text' group='g_trat'>Dentes fixos para quem perdeu ou vai perder todos os dentes de uma arcada.</cms:editable>
  <cms:editable name='t_protocolo_texto' label='02. Prótese Protocolo: texto do painel' type='textarea' height='90' group='g_trat' desc='Vazio mantém o texto atual do site' />
  <cms:editable name='t_protocolo_foto' label='02. Prótese Protocolo: foto do card' type='image' group='g_trat' width='1600' height='1600' enforce_max='1' quality='85' desc='Vazio mantém a foto atual' />
  <cms:editable name='t_facetas_nome' label='03. Lentes e Facetas: nome' type='text' group='g_trat'>Lentes e Facetas</cms:editable>
  <cms:editable name='t_facetas_curto' label='03. Lentes e Facetas: frase do card' type='text' group='g_trat'>Para ajustar cor, forma e alinhamento.</cms:editable>
  <cms:editable name='t_facetas_texto' label='03. Lentes e Facetas: texto do painel' type='textarea' height='90' group='g_trat' desc='Vazio mantém o texto atual do site' />
  <cms:editable name='t_facetas_foto' label='03. Lentes e Facetas: foto do card' type='image' group='g_trat' width='1600' height='1600' enforce_max='1' quality='85' desc='Vazio mantém a foto atual' />
  <cms:editable name='t_ortodontia_nome' label='04. Ortodontia: nome' type='text' group='g_trat'>Ortodontia</cms:editable>
  <cms:editable name='t_ortodontia_curto' label='04. Ortodontia: frase do card' type='text' group='g_trat'>Aparelhos para alinhar os dentes e a mordida.</cms:editable>
  <cms:editable name='t_ortodontia_texto' label='04. Ortodontia: texto do painel' type='textarea' height='90' group='g_trat' desc='Vazio mantém o texto atual do site' />
  <cms:editable name='t_ortodontia_foto' label='04. Ortodontia: foto do card' type='image' group='g_trat' width='1600' height='1600' enforce_max='1' quality='85' desc='Vazio mantém a foto atual' />
  <cms:editable name='t_alinhadores_nome' label='05. Alinhadores Invisíveis: nome' type='text' group='g_trat'>Alinhadores Invisíveis</cms:editable>
  <cms:editable name='t_alinhadores_curto' label='05. Alinhadores Invisíveis: frase do card' type='text' group='g_trat'>Alinhamento com discrição e planejamento digital.</cms:editable>
  <cms:editable name='t_alinhadores_texto' label='05. Alinhadores Invisíveis: texto do painel' type='textarea' height='90' group='g_trat' desc='Vazio mantém o texto atual do site' />
  <cms:editable name='t_alinhadores_foto' label='05. Alinhadores Invisíveis: foto do card' type='image' group='g_trat' width='1600' height='1600' enforce_max='1' quality='85' desc='Vazio mantém a foto atual' />
  <cms:editable name='t_geral_nome' label='06. Clínica Geral: nome' type='text' group='g_trat'>Clínica Geral</cms:editable>
  <cms:editable name='t_geral_curto' label='06. Clínica Geral: frase do card' type='text' group='g_trat'>Para prevenção, limpeza e restaurações.</cms:editable>
  <cms:editable name='t_geral_texto' label='06. Clínica Geral: texto do painel' type='textarea' height='90' group='g_trat' desc='Vazio mantém o texto atual do site' />
  <cms:editable name='t_geral_foto' label='06. Clínica Geral: foto do card' type='image' group='g_trat' width='1600' height='1600' enforce_max='1' quality='85' desc='Vazio mantém a foto atual' />
  <cms:repeatable name='depoimentos' label='Depoimentos (vídeos)' group='g_dep' order='20' stacked_layout='1' desc='Vídeo em .mp4 de até 50 MB (exporte do celular em MP4, ex.: CapCut). Capa vertical 3:4. Arraste para mudar a ordem.'>
    <cms:editable name='dep_nome' label='Nome' type='text' />
    <cms:editable name='dep_trat' label='Tratamento' type='text' />
    <cms:editable name='dep_capa' label='Foto de capa (vertical)' type='image' width='900' height='1200' enforce_max='1' quality='85' show_preview='1' preview_height='120' />
    <cms:editable name='dep_video' label='Vídeo (.mp4, até 50 MB)' type='file' />
  </cms:repeatable>
  <cms:editable name='video_sedacao' label='Vídeo do depoimento sobre sedação (.mp4)' type='file' group='g_medo' order='10' />
</cms:template>
<cms:set maps_url="https://www.google.com/maps/dir/?api=1&destination=<cms:show endereco />, <cms:show bairro />" scope='global' /><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><cms:attr seo_titulo /></title>
<meta name="description" content="<cms:attr seo_desc />">
<meta name="theme-color" content="#8C6B4C">
<link rel="canonical" href="https://saludodontologiafriburgo.com/">
<link rel="preload" as="font" type="font/woff2" href="assets/fonts/dm-serif-display-latin-400-normal.woff2" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="assets/fonts/hanken-grotesk-latin-wght-normal.woff2" crossorigin>
<link rel="preload" as="image" href="assets/img/hero-poster-desktop.jpg" media="(min-width: 768px)" fetchpriority="high">
<link rel="preload" as="image" href="assets/img/hero-poster-mobile.jpg" media="(max-width: 767px)" fetchpriority="high">
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="stylesheet" href="css/style.css">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Dentist","name":"Salud Odontologia","address":{"@type":"PostalAddress","streetAddress":"<cms:addslashes><cms:show endereco /></cms:addslashes>","addressLocality":"Nova Friburgo","addressRegion":"RJ","postalCode":"<cms:show cep />","addressCountry":"BR"},"telephone":"+55 <cms:show wa />","aggregateRating":{"@type":"AggregateRating","ratingValue":"5.0","reviewCount":"<cms:digitos aval_qtd />"}}
</script>
</head>
<body data-whats="55<cms:digitos wa />">
<a class="skip" href="#conteudo">Pular para o conteúdo</a>

<!-- 00 · NAVBAR -->
<header class="nav" id="nav">
  <div class="nav__in">
    <a class="nav__logo" href="#topo" aria-label="Salud Odontologia, início">
      <img class="nav__logo-ink" src="assets/img/logo-salud-simbolo-branco.png" alt="Salud Odontologia" width="359" height="112">
    </a>
    <nav class="nav__links" aria-label="Principal">
      <a href="#depoimentos">Depoimentos</a>
      <a href="#tratamentos">Tratamentos</a>
      <a href="#dra">Dra. Sâmya</a>
      <a href="#teste">Teste rápido</a>
      <a href="#contato">Contato</a>
    </nav>
    <a class="btn btn--sm" href="#" data-wa="geral">Agendar avaliação</a>
    <button class="nav__burger" aria-label="Abrir menu" aria-expanded="false" aria-controls="menu"><span></span><span></span></button>
  </div>
  <div class="nav__drawer" id="menu" hidden>
    <a href="#depoimentos">Depoimentos</a>
    <a href="#tratamentos">Tratamentos</a>
    <a href="#dra">Dra. Sâmya</a>
    <a href="#teste">Teste rápido</a>
    <a href="#contato">Contato</a>
  </div>
</header>

<main id="conteudo">

<!-- 01 · HERO (split-reveal-hero + horizontal-scroll-headline, ref. ADA) -->
<section class="hero" id="topo" aria-label="Apresentação">
  <div class="hero__stage">
    <div class="hero__film">
      <picture class="hero__poster" aria-hidden="true">
        <source media="(max-width: 767px)" srcset="assets/img/hero-poster-mobile.jpg">
        <img src="assets/img/hero-poster-desktop.jpg" alt="" width="1920" height="1080" fetchpriority="high" decoding="async">
      </picture>
      <div class="hero__tri">
        <video class="hero__video hero__video--side" data-offset="4.7" muted loop playsinline preload="none" aria-hidden="true"></video>
        <video class="hero__video" muted autoplay loop playsinline preload="metadata"
          data-src-desktop="assets/video/hero-mobile.mp4"
          data-src-mobile="assets/video/hero-mobile.mp4"
          data-poster-mobile="assets/img/hero-poster-mobile.jpg"
          aria-hidden="true"></video>
        <video class="hero__video hero__video--side" data-offset="9.4" muted loop playsinline preload="none" aria-hidden="true"></video>
      </div>
      <div class="hero__shade"></div>
    </div>
    <h1 class="hero__title"><span><cms:destaque hero_l1 /></span><span><cms:destaque hero_l2 /></span></h1>
    <p class="hero__place"><cms:destaque hero_local /></p>
    <div class="hero__run" aria-hidden="true"><span class="hero__run-text"><cms:destaque hero_faixa /></span></div>
    <ul class="hero__tags">
      <cms:each hero_tags sep=','><li><cms:attr item /></li></cms:each>
    </ul>
    <a class="btn hero__cta" href="#" data-wa="geral"><cms:destaque hero_btn /></a>
  </div>
</section>

<!-- 02 · SEM MEDO (sticky-media-column + text-fill-on-scroll, ref. ADA) -->
<section class="fear" id="sem-medo">
  <div class="fear__stage">
    <p class="fear__lead"><cms:destaque medo_titulo /></p>
    <figure class="fear__photo">
      <video class="fear__video" muted loop playsinline preload="none" data-poster="assets/img/sem-medo-dra-poster.webp" data-src="assets/video/sem-medo-dra.mp4" aria-label="Dra. Sâmya explica o tratamento usando um modelo de prótese"></video>
    </figure>
    <div class="fear__right">
      <p class="fear__giant" data-fill><cms:attr medo_texto /></p>
      <div class="fear__end">
        <ul class="fear__quotes">
          <cms:show_repeatable 'medo_frases'><li><p>“<cms:attr frase />”</p><cite><cms:attr nome /></cite></li></cms:show_repeatable>
        </ul>
        <div class="fear__people">
          <span class="fear__avatars" aria-hidden="true">
            <img src="assets/img/faces/06-rejane.jpg" alt="" loading="lazy" width="240" height="320">
            <img src="assets/img/faces/05-eliana.jpg" alt="" loading="lazy" width="240" height="320">
            <img src="assets/img/faces/09-delizete.jpg" alt="" loading="lazy" width="240" height="320">
            <span class="fear__bubble"><strong>5,0</strong><small><cms:attr aval_qtd /> avaliações</small></span>
          </span>
          <button class="link" data-video="<cms:if video_sedacao><cms:show video_sedacao /><cms:else />assets/video/depoimentos/sedacao.mp4</cms:if>">Assistir o depoimento sobre sedação</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 02b · NÚMEROS -->
<section class="factsec" aria-label="Números da Salud">
  <div class="wrap">
    <dl class="facts">
      <div><dt data-count="<cms:digitos anos />"><cms:digitos anos /></dt><dd>anos de Odontologia</dd></div>
      <div><dt><span>+</span><span data-count="<cms:digitos implantes_mil />"><cms:digitos implantes_mil /></span><span> mil</span></dt><dd>implantes realizados</dd></div>
      <div><dt><span data-count="5" data-decimals="1">5,0</span></dt><dd>no Google, com <cms:attr aval_qtd /> avaliações</dd></div>
      <div><dt class="facts__word"><cms:attr num_sedacao /></dt><dd><cms:attr num_sedacao_txt /></dd></div>
    </dl>
  </div>
</section>

<!-- 06 · ASSINATURA: pacientes → fileira → círculo → portal → carrossel (ref. Rebelliously "Voices") -->
<section class="voices" id="depoimentos" aria-label="Depoimentos de pacientes">
  <div class="voices__stage">
    <div class="voices__title">
      <p class="voices__eyebrow"><cms:attr dep_selo /></p>
      <h2 class="h2"><cms:destaque dep_titulo /></h2>
    </div>
    <div class="voices__cards"></div>
    <div class="voices__dark" aria-hidden="true"></div>
    <svg class="voices__rings" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><ellipse cx="50" cy="50" rx="30" ry="44"/><ellipse cx="50" cy="50" rx="42" ry="47"/></svg>
    <p class="voices__word" aria-hidden="true">Sorrisos</p>
    <p class="voices__head"><cms:destaque dep_titulo2 /></p>
    <div class="voices__portal">
      <button class="voices__play" data-video="assets/video/depoimentos/depo-jose-paulo.mp4">
        <picture><source srcset="assets/img/faces/01-jose-paulo-lg.webp" type="image/webp"><img src="assets/img/faces/01-jose-paulo-lg.jpg" alt="" loading="lazy" width="840" height="1120"></picture>
        <span class="vcard__play" aria-hidden="true"></span>
        <span class="sr voices__sr">Assistir depoimento de José Paulo</span>
      </button>
      <button class="glass voices__arrow voices__arrow--prev" data-dir="-1" aria-label="Depoimento anterior">‹</button>
      <button class="glass voices__arrow voices__arrow--next" data-dir="1" aria-label="Próximo depoimento">›</button>
      <div class="voices__info">
        <p class="voices__caption"><strong>José Paulo</strong> · <span>Prótese protocolo</span></p>
        <p class="voices__count"><span class="voices__i">1</span> / <span class="voices__n">7</span></p>
      </div>
    </div>
    <ul class="voices__data" hidden><cms:show_repeatable 'depoimentos'><cms:if dep_video><li data-nome="<cms:attr dep_nome />" data-trat="<cms:attr dep_trat />" data-capa="<cms:show dep_capa />" data-video="<cms:show dep_video />"></li></cms:if></cms:show_repeatable></ul>
    <div class="voices__foot">
      <p>Responsável técnica: <cms:attr cro />. Depoimentos publicados com autorização dos pacientes.</p>
      <a class="btn btn--sm" href="#" data-wa="depoimentos">Começar agora</a>
    </div>
  </div>
</section>

<!-- 03 · TRATAMENTOS (bento, ref. LAVA) -->
<section class="treat stack" id="tratamentos">
  <div class="wrap">
    <h2 class="h2 treat__title"><cms:attr trat_titulo /></h2>
    <p class="treat__lead"><cms:attr trat_texto /></p>
    <div class="bento">
      <button class="tile tile--xl" data-modal="implantes" data-title="<cms:attr t_implantes_nome />" data-for="<cms:attr t_implantes_curto />" data-text="<cms:attr t_implantes_texto />"><cms:if t_implantes_foto><img src="<cms:show t_implantes_foto />" alt="" loading="lazy"><cms:else /><picture><source srcset="assets/img/trat/s-implantes.webp" type="image/webp"><img src="assets/img/trat/s-implantes.jpg" alt="" loading="lazy"></picture></cms:if><span class="tile__n">01</span><span class="tile__name"><cms:attr t_implantes_nome /></span><span class="tile__for"><cms:attr t_implantes_curto /></span></button>
      <button class="tile tile--l" data-modal="protocolo" data-title="<cms:attr t_protocolo_nome />" data-for="<cms:attr t_protocolo_curto />" data-text="<cms:attr t_protocolo_texto />"><cms:if t_protocolo_foto><img src="<cms:show t_protocolo_foto />" alt="" loading="lazy"><cms:else /><picture><source srcset="assets/img/trat/s-protocolo.webp" type="image/webp"><img src="assets/img/trat/s-protocolo.jpg" alt="" loading="lazy"></picture></cms:if><span class="tile__n">02</span><span class="tile__name"><cms:attr t_protocolo_nome /></span><span class="tile__for"><cms:attr t_protocolo_curto /></span></button>
      <button class="tile tile--l" data-modal="facetas" data-title="<cms:attr t_facetas_nome />" data-for="<cms:attr t_facetas_curto />" data-text="<cms:attr t_facetas_texto />"><cms:if t_facetas_foto><img src="<cms:show t_facetas_foto />" alt="" loading="lazy"><cms:else /><picture><source srcset="assets/img/trat/s-facetas.webp" type="image/webp"><img src="assets/img/trat/s-facetas.jpg" alt="" loading="lazy"></picture></cms:if><span class="tile__n">03</span><span class="tile__name"><cms:attr t_facetas_nome /></span><span class="tile__for"><cms:attr t_facetas_curto /></span></button>
      <button class="tile tile--t" data-modal="ortodontia" data-title="<cms:attr t_ortodontia_nome />" data-for="<cms:attr t_ortodontia_curto />" data-text="<cms:attr t_ortodontia_texto />"><cms:if t_ortodontia_foto><img src="<cms:show t_ortodontia_foto />" alt="" loading="lazy"><cms:else /><picture><source srcset="assets/img/trat/s-ortodontia.webp" type="image/webp"><img src="assets/img/trat/s-ortodontia.jpg" alt="" loading="lazy"></picture></cms:if><span class="tile__n">04</span><span class="tile__name"><cms:attr t_ortodontia_nome /></span><span class="tile__for"><cms:attr t_ortodontia_curto /></span></button>
      <button class="tile tile--t" data-modal="alinhadores" data-title="<cms:attr t_alinhadores_nome />" data-for="<cms:attr t_alinhadores_curto />" data-text="<cms:attr t_alinhadores_texto />"><cms:if t_alinhadores_foto><img src="<cms:show t_alinhadores_foto />" alt="" loading="lazy"><cms:else /><picture><source srcset="assets/img/trat/s-alinhadores.webp" type="image/webp"><img src="assets/img/trat/s-alinhadores.jpg" alt="" loading="lazy"></picture></cms:if><span class="tile__n">05</span><span class="tile__name"><cms:attr t_alinhadores_nome /></span><span class="tile__for"><cms:attr t_alinhadores_curto /></span></button>
      <button class="tile tile--t" data-modal="geral" data-title="<cms:attr t_geral_nome />" data-for="<cms:attr t_geral_curto />" data-text="<cms:attr t_geral_texto />"><cms:if t_geral_foto><img src="<cms:show t_geral_foto />" alt="" loading="lazy"><cms:else /><picture><source srcset="assets/img/trat/s-geral.webp" type="image/webp"><img src="assets/img/trat/s-geral.jpg" alt="" loading="lazy"></picture></cms:if><span class="tile__n">06</span><span class="tile__name"><cms:attr t_geral_nome /></span><span class="tile__for"><cms:attr t_geral_curto /></span></button>
    </div>
  </div>
</section>

<!-- 04 · DRA. SÂMYA -->
<section class="dra" id="dra">
  <div class="wrap dra__grid">
    <figure class="dra__photo reveal-clip">
      <cms:if dra_foto><img src="<cms:show dra_foto />" alt="Dra. Sâmya Saib no consultório da Salud" loading="lazy" width="1200" height="1500"><cms:else /><picture>
        <source srcset="assets/img/dra-samya.webp" type="image/webp">
        <img src="assets/img/dra-samya.jpg" alt="Dra. Sâmya Saib no consultório da Salud" loading="lazy" width="1200" height="1500">
      </picture></cms:if>
    </figure>
    <div class="dra__body">
      <p class="dra__years"><span data-count="<cms:digitos anos />"><cms:digitos anos /></span> anos de Odontologia</p>
      <h2 class="h2">Dra. Sâmya Saib</h2>
      <p class="dra__role"><cms:attr dra_cargo /></p>
      <p class="dra__bio"><cms:destaque dra_bio /></p>
      <blockquote class="dra__quote">
        <p><cms:destaque dra_frase /></p>
        <cite>Dra. Sâmya Saib</cite>
      </blockquote>
      <a class="link" href="#" data-wa="dra">Agendar consulta</a>
    </div>
  </div>
  <div class="wrap dra__team">
    <div class="dra__team-body">
      <h3 class="h3"><cms:attr clin_titulo /></h3>
      <p><cms:destaque clin_texto /></p>
      <ul class="awards">
        <cms:show_repeatable 'premios'><li><strong><cms:attr premio /></strong><span><cms:attr detalhe /></span></li></cms:show_repeatable>
      </ul>
    </div>
  </div>
  <div class="clinic" aria-label="Fotos da clínica">
    <div class="clinic__track" tabindex="0">
      <cms:show_repeatable 'fotos_clinica'><cms:if foto><button class="clinic__slide" type="button" data-shot="<cms:sub k_count '1' />" aria-label="Ampliar foto <cms:show k_count /> da clínica"><img src="<cms:show foto />" alt="Ambiente da Salud Odontologia, foto <cms:show k_count />" loading="lazy" width="960" height="1280"></button></cms:if></cms:show_repeatable>
    </div>
    <div class="wrap clinic__bar">
      <span class="clinic__count"><b>01</b> / 10</span>
      <span class="clinic__progress" aria-hidden="true"><i></i></span>
      <span class="clinic__nav">
        <button class="clinic__btn clinic__prev" type="button" aria-label="Fotos anteriores"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <button class="clinic__btn clinic__next" type="button" aria-label="Próximas fotos"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
      </span>
    </div>
  </div>
</section>

<!-- 05 · TESTE RÁPIDO (deck + anel, ref. RO) -->
<section class="quiz" id="teste">
  <div class="wrap quiz__grid">
    <div class="quiz__intro">
      <h2 class="h2"><cms:attr quiz_titulo /></h2>
      <p><cms:attr quiz_texto /></p>
      <div class="ring" aria-hidden="true">
        <svg viewBox="0 0 100 100"><circle cx="50" cy="50" r="46" class="ring__bg"/><circle cx="50" cy="50" r="46" class="ring__fg"/></svg>
        <span class="ring__label"><span class="ring__i">1</span>/<span class="ring__t">4</span></span>
      </div>
    </div>
    <div class="deck" aria-live="polite"></div>
  </div>
</section>

<!-- 08 · AVALIAÇÕES GOOGLE (colunas em loop) -->
<section class="reviews" id="avaliacoes">
  <div class="wrap reviews__grid">
    <div class="reviews__head">
      <h2 class="h2"><cms:attr aval_titulo /></h2>
      <p class="reviews__score"><span data-count="5" data-decimals="1">5,0</span><span class="stars" aria-label="5 de 5 estrelas">★★★★★</span></p>
      <p class="reviews__count">Nota no Google, com <cms:attr aval_qtd /> avaliações.</p>
      <a class="link" href="<cms:attr aval_link />" target="_blank" rel="noopener">Ver todas no Google</a>
    </div>
    <div class="gcols" role="region" aria-label="Avaliações reais do Google">
      <div class="gcol gcol--0"><ul class="gcol__track" style="--dur:38s"><li class="gcard"><blockquote><p>“O atendimento é sem palavras. A paciência que os profissionais têm com o paciente é algo fora do sério.”</p><footer><span class="gcard__av gcard__av--1" aria-hidden="true">GC</span><span class="gcard__who"><cite>Gleison Costa</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard"><blockquote><p>“Descobri a clínica pelo Google, fui muito bem atendida, com rapidez, com carinho e principalmente respeito com o meu quadro clínico.”</p><footer><span class="gcard__av gcard__av--2" aria-hidden="true">VD</span><span class="gcard__who"><cite>Vânia Duarte Wilson Neves</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard"><blockquote><p>“Fui muito bem atendida desde o contato via WhatsApp. A clínica realmente faz jus ao que se propõe.”</p><footer><span class="gcard__av gcard__av--3" aria-hidden="true">PA</span><span class="gcard__who"><cite>Patricia Abreu</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“O atendimento é sem palavras. A paciência que os profissionais têm com o paciente é algo fora do sério.”</p><footer><span class="gcard__av gcard__av--1" aria-hidden="true">GC</span><span class="gcard__who"><cite>Gleison Costa</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“Descobri a clínica pelo Google, fui muito bem atendida, com rapidez, com carinho e principalmente respeito com o meu quadro clínico.”</p><footer><span class="gcard__av gcard__av--2" aria-hidden="true">VD</span><span class="gcard__who"><cite>Vânia Duarte Wilson Neves</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“Fui muito bem atendida desde o contato via WhatsApp. A clínica realmente faz jus ao que se propõe.”</p><footer><span class="gcard__av gcard__av--3" aria-hidden="true">PA</span><span class="gcard__who"><cite>Patricia Abreu</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li></ul></div>
      <div class="gcol gcol--1"><ul class="gcol__track" style="--dur:46s"><li class="gcard"><blockquote><p>“Equipe nota mil, fui muito bem acolhido por todas. Só agradecer a todo carinho recebido.”</p><footer><span class="gcard__av gcard__av--0" aria-hidden="true">RS</span><span class="gcard__who"><cite>Reinaldo Salomão</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard"><blockquote><p>“Desde quando comecei meu tratamento, fui bem tratada e trouxe meus pais juntos. Além de conseguir custear todo o tratamento.”</p><footer><span class="gcard__av gcard__av--1" aria-hidden="true">LF</span><span class="gcard__who"><cite>Lis Ferreira</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard"><blockquote><p>“A equipe é extremamente atenciosa, passa muita segurança e o ambiente é super acolhedor. Recomendo de olhos fechados.”</p><footer><span class="gcard__av gcard__av--2" aria-hidden="true">AB</span><span class="gcard__who"><cite>Ana Beatriz</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“Equipe nota mil, fui muito bem acolhido por todas. Só agradecer a todo carinho recebido.”</p><footer><span class="gcard__av gcard__av--0" aria-hidden="true">RS</span><span class="gcard__who"><cite>Reinaldo Salomão</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“Desde quando comecei meu tratamento, fui bem tratada e trouxe meus pais juntos. Além de conseguir custear todo o tratamento.”</p><footer><span class="gcard__av gcard__av--1" aria-hidden="true">LF</span><span class="gcard__who"><cite>Lis Ferreira</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“A equipe é extremamente atenciosa, passa muita segurança e o ambiente é super acolhedor. Recomendo de olhos fechados.”</p><footer><span class="gcard__av gcard__av--2" aria-hidden="true">AB</span><span class="gcard__who"><cite>Ana Beatriz</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li></ul></div>
      <div class="gcol gcol--2"><ul class="gcol__track" style="--dur:42s"><li class="gcard"><blockquote><p>“Clínica impecável! Profissionais altamente qualificados e equipamentos de ponta.”</p><footer><span class="gcard__av gcard__av--3" aria-hidden="true">BA</span><span class="gcard__who"><cite>Beatriz Araujo</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard"><blockquote><p>“Profissionais incríveis, em todo o sentido, a receptividade incrível! Carinho, atenção e acima de tudo profissionalismo.”</p><footer><span class="gcard__av gcard__av--0" aria-hidden="true">RJ</span><span class="gcard__who"><cite>Rosa Jacomino</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard"><blockquote><p>“O atendimento é sem palavras. A paciência que os profissionais têm com o paciente é algo fora do sério.”</p><footer><span class="gcard__av gcard__av--1" aria-hidden="true">GC</span><span class="gcard__who"><cite>Gleison Costa</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“Clínica impecável! Profissionais altamente qualificados e equipamentos de ponta.”</p><footer><span class="gcard__av gcard__av--3" aria-hidden="true">BA</span><span class="gcard__who"><cite>Beatriz Araujo</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“Profissionais incríveis, em todo o sentido, a receptividade incrível! Carinho, atenção e acima de tudo profissionalismo.”</p><footer><span class="gcard__av gcard__av--0" aria-hidden="true">RJ</span><span class="gcard__who"><cite>Rosa Jacomino</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li><li class="gcard" aria-hidden="true"><blockquote><p>“O atendimento é sem palavras. A paciência que os profissionais têm com o paciente é algo fora do sério.”</p><footer><span class="gcard__av gcard__av--1" aria-hidden="true">GC</span><span class="gcard__who"><cite>Gleison Costa</cite><span>Avaliação no Google</span></span><svg class="gcard__g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.6v3h3.9c2.2-2.1 3.5-5.1 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.3a12 12 0 0 0 0 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4A12 12 0 0 0 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></footer></blockquote></li></ul></div>
    </div>
  </div>
</section>

<!-- 09 · FAQ -->
<section class="faq" id="faq">
  <div class="wrap faq__grid">
    <h2 class="h2"><cms:attr faq_titulo /></h2>
    <div class="faq__list">
      <cms:show_repeatable 'faq'><details><summary><cms:attr pergunta /></summary><p><cms:destaque resposta /></p></details></cms:show_repeatable>
    </div>
    <a class="link faq__cta" href="#" data-wa="duvida">Tirar dúvida</a>
  </div>
</section>

<!-- 10 · LOCALIZAÇÃO -->
<section class="local" id="contato">
  <div class="wrap local__grid">
    <div class="map" id="map">
      <button class="map__load" aria-label="Carregar mapa"><span>Carregando mapa…</span></button>
    </div>
    <div class="local__body">
      <h2 class="h2"><cms:attr local_titulo /></h2>
      <address><cms:attr endereco /><br><cms:attr bairro /><br><cms:attr cep /></address>
      <p class="local__hours"><cms:attr local_horario /></p>
      <div class="local__btns">
        <a class="btn btn--ghost" href="<cms:attr maps_url />" target="_blank" rel="noopener">Como chegar</a>
        <a class="btn" href="#" data-wa="geral">WhatsApp</a>
      </div>
    </div>
  </div>
</section>
<!-- 10b · CONVITE (mosaico de rostos sob véu, ref. Rebelliously) -->
<!-- Rostos: pacientes da clínica com autorização de imagem (acervo + LP). Sem a paciente do protocolo, a pedido da Dra. -->
<section class="convite" id="agendar" aria-labelledby="convite-title">
  <div class="convite__grid" aria-hidden="true"><picture><source srcset="assets/img/mosaic/m01.webp" type="image/webp"><img src="assets/img/mosaic/m01.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m11.webp" type="image/webp"><img src="assets/img/mosaic/m11.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m10.webp" type="image/webp"><img src="assets/img/mosaic/m10.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m04.webp" type="image/webp"><img src="assets/img/mosaic/m04.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m02.webp" type="image/webp"><img src="assets/img/mosaic/m02.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m07.webp" type="image/webp"><img src="assets/img/mosaic/m07.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m05.webp" type="image/webp"><img src="assets/img/mosaic/m05.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m03.webp" type="image/webp"><img src="assets/img/mosaic/m03.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m08.webp" type="image/webp"><img src="assets/img/mosaic/m08.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m09.webp" type="image/webp"><img src="assets/img/mosaic/m09.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m12.webp" type="image/webp"><img src="assets/img/mosaic/m12.jpg" alt="" loading="lazy" width="480" height="720"></picture><picture><source srcset="assets/img/mosaic/m06.webp" type="image/webp"><img src="assets/img/mosaic/m06.jpg" alt="" loading="lazy" width="480" height="720"></picture></div>
  <div class="convite__veil" aria-hidden="true"></div>
  <div class="convite__body">
    <p class="eyebrow"><cms:attr conv_selo /></p>
    <h2 class="h2" id="convite-title"><cms:destaque conv_titulo /></h2>
    <p class="convite__text"><cms:destaque conv_texto /></p>
    <a class="btn btn--lg" href="#" data-wa="geral">Agendar avaliação</a>
    <ul class="convite__social">
      <cms:if instagram><li><a href="<cms:attr instagram />" target="_blank" rel="noopener" aria-label="Instagram da Salud"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/></svg></a></li></cms:if>
      <cms:if facebook><li><a href="<cms:attr facebook />" target="_blank" rel="noopener" aria-label="Facebook da Salud"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8a0 0 0 0 1 0 0z"/></svg></a></li></cms:if>
      <li><a href="#" data-wa="geral" aria-label="WhatsApp da Salud"><svg viewBox="0 0 24 24"><path d="M3.5 20.5l1.3-4.2A8.5 8.5 0 1 1 8 19.4z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 .9a5 5 0 0 1-2.8-2.8l.9-1-1-2z"/></svg></a></li>
    </ul>
  </div>
</section>
</main>

<!-- 11 · RODAPÉ (nome em display gigante, ref. Rebelliously) -->
<footer class="foot">
  <span class="foot__orb foot__orb--a" aria-hidden="true"></span><span class="foot__orb foot__orb--b" aria-hidden="true"></span><span class="foot__orb foot__orb--c" aria-hidden="true"></span>
  <div class="wrap foot__top">
    <div class="foot__brand">
      <img src="assets/img/logo-salud-simbolo-branco.png" alt="Salud Odontologia" width="359" height="112" loading="lazy">
      <p><cms:destaque rod_texto /></p>
    </div>
    <nav class="foot__col" aria-label="Rodapé">
      <h3>Navegue</h3>
      <ul><li><a href="#depoimentos">Depoimentos</a></li><li><a href="#tratamentos">Tratamentos</a></li><li><a href="#dra">Dra. Sâmya</a></li><li><a href="#teste">Teste rápido</a></li><li><a href="#faq">Dúvidas</a></li></ul>
    </nav>
    <div class="foot__col">
      <h3>Atendimento</h3>
      <ul><li><a href="#" data-wa="geral">Agendar avaliação</a></li><li><a href="<cms:attr maps_url />" target="_blank" rel="noopener">Como chegar</a></li><li><small><cms:attr endereco /><br><cms:attr bairro /></small></li></ul>
    </div>
    <div class="foot__col">
      <h3>Redes</h3>
      <ul><cms:if instagram><li><a href="<cms:attr instagram />" target="_blank" rel="noopener">Instagram</a></li></cms:if><cms:if facebook><li><a href="<cms:attr facebook />" target="_blank" rel="noopener">Facebook</a></li></cms:if><li><a href="#" data-wa="geral">WhatsApp</a></li></ul>
    </div>
  </div>
  <p class="foot__giant" aria-hidden="true"><span>Salud</span><em>Odontologia</em></p>
  <p class="foot__motto"><cms:destaque rod_frase /></p>
  <div class="wrap foot__bar">
    <p>Responsável técnica: <cms:attr cro /></p>
    <p>© <cms:date format='Y' /> Salud Odontologia · Site por Agência Nzila</p>
  </div>
</footer>

<a class="fab" href="#" data-wa="geral" aria-label="Agendar pelo WhatsApp">Agendar</a>
<div class="hint" aria-hidden="true"><span>Role</span><i></i></div>
<div class="sprog" aria-hidden="true"><b></b></div>

<!-- PAINEL DE TRATAMENTO (lateral no desktop, bottom sheet no celular) -->
<dialog data-lenis-prevent class="lightbox" aria-label="Fotos da clínica">
  <figure class="lightbox__fig"><img alt=""><figcaption class="lightbox__cap"></figcaption></figure>
  <button class="lightbox__btn lightbox__prev" type="button" aria-label="Foto anterior"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M13 8H3M7 4L3 8l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
  <button class="lightbox__btn lightbox__next" type="button" aria-label="Próxima foto"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
  <span class="lightbox__count" aria-live="polite"></span>
  <button class="lightbox__close" type="button" aria-label="Fechar">×</button>
</dialog>
<dialog data-lenis-prevent class="drawer" id="modal" aria-labelledby="modal-title">
  <div class="drawer__in">
    <div class="drawer__grip" aria-hidden="true"><i></i></div>
    <button class="drawer__x" aria-label="Fechar">×</button>
    <div class="drawer__body">
      <p class="drawer__n"></p>
      <h3 class="h3" id="modal-title"></h3>
      <p class="drawer__for"></p>
      <p class="drawer__text"></p>
      <figure class="drawer__media" hidden></figure>
      <div class="drawer__cases">
        <p class="drawer__label">Casos de pacientes da Salud</p>
        <div class="drawer__grid"></div>
        <p class="drawer__legal">Casos reais, publicados com autorização dos pacientes. Cada tratamento é avaliado individualmente e os resultados variam de pessoa para pessoa. Responsável técnica: <cms:attr cro />.</p>
      </div>
    </div>
    <div class="drawer__foot"><a class="btn" href="#" data-wa="trat">Avaliar meu caso</a></div>
  </div>
</dialog>

<!-- PLAYER -->
<dialog data-lenis-prevent class="player" id="player" aria-label="Vídeo de depoimento">
  <button class="modal__x" aria-label="Fechar">×</button>
  <video controls playsinline preload="none"></video>
</dialog>

<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js" defer></script>
<script src="js/main.js" defer></script>
</body>
</html>
<?php COUCH::invoke(); ?>

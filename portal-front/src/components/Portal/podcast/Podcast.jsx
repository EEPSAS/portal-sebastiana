/**
 * Podcast.jsx - Seção Institucional do Projeto "Radioatividade" (Podcast Escolar)
 *
 * Papel Didático:
 * Apresenta na página inicial do Portal o projeto de protagonismo estudantil do Terceirão.
 */
import './podcast.css';

const PodcastSection = () => {
  return (
    <section id="podcast" className="portal-podcast-section">
      <div className="container">
        {/* GRID PRINCIPAL */}
        <div className="row gy-5 align-items-start">

          {/* COLUNA ESQUERDA: APRESENTAÇÃO */}
          <div className="col-12 col-lg-6">
            <span className="portal-podcast__badge">
              PODCAST DO TERCEIRÃO 2026
            </span>

            <h2 className="portal-podcast__title">
              RADIO<span>ATIVIDADE</span>
            </h2>

            <p className="portal-podcast__lead">
              O conhecimento é o maior ato de rebeldia contra o sistema.
            </p>

            <p className="portal-podcast__desc">
              A Radioatividade é o podcast oficial do Terceirão 2026, produzido pelos próprios estudantes para debater temas que importam: educação, carreira, sociedade, ciência e cidadania.
            </p>

            <a href="#Sobre-nos" className="portal-podcast__btn-learn">
              Saiba mais sobre o projeto
            </a>

            <h3 className="portal-podcast__section-heading">
              Conheça a Radioatividade
            </h3>

            {/* 4 CARDS PEQUENOS */}
            <div className="portal-podcast__features-grid">
              <div className="portal-podcast__feature-card">
                <div className="portal-podcast__feature-icon">🎙️</div>
                <h4 className="portal-podcast__feature-title">Feito por alunos</h4>
                <p className="portal-podcast__feature-desc">Produzido integralmente pelos estudantes do Terceirão 2026.</p>
              </div>

              <div className="portal-podcast__feature-card">
                <div className="portal-podcast__feature-icon">📻</div>
                <h4 className="portal-podcast__feature-title">Temas atuais</h4>
                <p className="portal-podcast__feature-desc">Abordagem relevante e atualizada sobre os temas que impactam a vida dos estudantes.</p>
              </div>

              <div className="portal-podcast__feature-card">
                <div className="portal-podcast__feature-icon">📡</div>
                <h4 className="portal-podcast__feature-title">Senso de pertencimento</h4>
                <p className="portal-podcast__feature-desc">Fortalecimento do sentimento de pertencimento à comunidade estudantil.</p>
              </div>

              <div className="portal-podcast__feature-card">
                <div className="portal-podcast__feature-icon">👥</div>
                <h4 className="portal-podcast__feature-title">Comunidade</h4>
                <p className="portal-podcast__feature-desc">Conteúdo de valor para estudantes, famílias e educadores.</p>
              </div>
            </div>
          </div>

          {/* COLUNA DIREITA: EPISÓDIOS & DESTAQUE */}
          <div className="col-12 col-lg-6">
            {/* CARD GRANDE EM DESTAQUE — Chamada institucional da temporada 2026 */}
            <div className="portal-podcast__featured-card">
              <div className="portal-podcast__featured-top">
                {/* Ícone em destaque com identidade visual do projeto Radioatividade */}
                <div className="portal-podcast__featured-icon" aria-hidden="true">
                  <i className="bi bi-broadcast"></i>
                </div>
                <span className="portal-podcast__tag">ESTÚDIO RADIOATIVIDADE • 2026</span>
              </div>

              <h3 className="portal-podcast__featured-title">
                A Voz do Terceirão no Ar: Ideias, Histórias e Protagonismo
              </h3>

              <p className="portal-podcast__featured-desc">
                Microfones ligados na EEPSAS! Um espaço feito de estudante para estudante,
                reunindo bate-papos descontraídos, entrevistas com professores e debates sobre
                educação, futuro e o dia a dia da nossa comunidade em Jaguaraçu.
              </p>

              {/* Selos rápidos com os pilares do programa */}
              <div className="portal-podcast__featured-meta">
                <span className="portal-podcast__meta-pill">
                  <i className="bi bi-mic-fill" aria-hidden="true"></i>
                  Entrevistas &amp; Debates
                </span>
                <span className="portal-podcast__meta-pill">
                  <i className="bi bi-soundwave" aria-hidden="true"></i>
                  Produção Estudantil
                </span>
                <span className="portal-podcast__meta-pill">
                  <i className="bi bi-stars" aria-hidden="true"></i>
                  Terceirão 2026
                </span>
              </div>

              <div className="portal-podcast__featured-actions">
                <a
                  href="https://youtu.be/DVkXXb2DGG4?is=eqgaOGd8ax8kGiHq"
                  className="portal-podcast__btn-listen text-decoration-none"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <i className="bi bi-play-circle-fill" aria-hidden="true"></i>
                  Assistir no YouTube
                </a>
                <a
                  href="https://www.instagram.com/eepsas26/"
                  className="portal-podcast__btn-youtube text-decoration-none"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <i className="bi bi-instagram me-2" aria-hidden="true"></i>
                  Acompanhar @eepsas26
                </a>
              </div>
            </div>

            {/* LISTA DE EPISÓDIOS */}
            <div className="portal-podcast__episodes-header">
              <h3 className="portal-podcast__episodes-title">
                Últimos episódios
              </h3>
            </div>

            <div className="portal-podcast__episodes-list">
              <div className="portal-podcast__episode-item">
                <a href="https://youtu.be/DVkXXb2DGG4?is=eqgaOGd8ax8kGiHq" type="button" className="portal-podcast__play-circle text-decoration-none" aria-label="Tocar episódio 2" target="_blank">
                  ▶
                </a>
                <div className="portal-podcast__episode-info">
                  <h4 className="portal-podcast__episode-title">
                    Ep. 01 Oque esperar da copa do mundo?
                  </h4>
                </div>
              </div>
            </div>
          </div>

        </div>

       
        

      </div>
    </section>
  );
};

export default PodcastSection;

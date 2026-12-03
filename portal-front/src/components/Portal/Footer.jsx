import { useState } from "react";
import { Link } from "react-router";

const SCHOOL_EMAIL = "escola.361453@educacao.mg.gov.br";
// URL mailto com assunto padrão para abrir o cliente de e-mail configurado no dispositivo
const SCHOOL_CONTACT_MAILTO = `mailto:${SCHOOL_EMAIL}?subject=${encodeURIComponent("Contato - Portal EEPSAS")}`;
// Número oficial no formato DDI (55) + DDD (31) + telefone para abertura direta no WhatsApp
const SCHOOL_WHATSAPP_URL = `https://wa.me/553171910470?text=${encodeURIComponent("Olá! Gostaria de entrar em contato com a EEPSAS.")}`;

const Footer = () => {
  // Controla o feedback visual temporário ao copiar o e-mail (fallback útil quando o dispositivo não tem app de e-mail padrão)
  const [emailCopied, setEmailCopied] = useState(false);

  const handleCopyEmail = async () => {
    try {
      await navigator.clipboard.writeText(SCHOOL_EMAIL);
      setEmailCopied(true);
      setTimeout(() => setEmailCopied(false), 2500);
    } catch {
      // Fallback silencioso caso o navegador bloqueie a API de área de transferência
      setEmailCopied(false);
    }
  };

  return (
    <footer className="portal-footer">
      <div className="container">
        <div className="row gy-5 align-items-start">
          
          {/* Coluna 1: Logo, Contatos, Endereço e Frase de Impacto */}
          <div className="col-12 col-md-4 d-flex flex-column gap-3">
            <div className="d-flex align-items-center gap-2">
              <span className="portal-footer__brand-icon">
                △
              </span>
              <h2 className="m-0 fw-bold fs-4 text-white">EEPSAS</h2>
            </div>

            

            <blockquote className="blockquote fs-6 text-white-50 m-0">
              {/* E-mail oficial clicável (mailto) + botão de copiar para dispositivos sem app de e-mail padrão */}
              <p className="mb-2 d-flex flex-wrap align-items-center gap-2">
                <a
                  href={SCHOOL_CONTACT_MAILTO}
                  className="text-white d-inline-flex align-items-center gap-2"
                  title="Abrir no aplicativo de e-mail"
                >
                  <i className="bi bi-envelope" aria-hidden="true"></i>
                  <span>{SCHOOL_EMAIL}</span>
                </a>
                <button
                  type="button"
                  onClick={handleCopyEmail}
                  className="btn btn-sm btn-outline-light py-0 px-2"
                  title="Copiar e-mail da escola"
                  aria-label="Copiar e-mail da escola"
                >
                  <i className={`bi ${emailCopied ? "bi-check2" : "bi-clipboard"} me-1`} aria-hidden="true"></i>
                  <span className="small">{emailCopied ? "Copiado!" : "Copiar"}</span>
                </button>
              </p>
              {/* Telefone oficial com link direto para conversa no WhatsApp em nova aba */}
              <p className="mb-1">
                <a
                  href={SCHOOL_WHATSAPP_URL}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-white d-inline-flex align-items-center gap-2"
                  title="Conversar pelo WhatsApp da escola"
                >
                  <i className="bi bi-whatsapp" aria-hidden="true"></i>
                  <span>(31) 7191-0470</span>
                </a>
              </p>
              <br />
              <p className="mb-1 text-white">EEPSAS Jaguaraçu, Rua São José nº 30</p>
              <p className="mb-0 text-white">Cidade de Jaguaraçu - MG</p>
            </blockquote>
          </div>

          {/* Coluna 2: Redes Sociais / Textos do Meio e Links */}
          <div className="col-12 col-md-4 d-flex flex-column gap-3">
            <div>
              <p className="mb-1 text-white-50">Siga o:</p>
              <p className="mb-1 text-white">Instagram do Terceirão:</p>
              <a href="https://www.instagram.com/eepsas26/" className="fw-bold">@eepsas26</a>
            </div>

            <div>
              <p className="mb-1 text-white">Instagram da escola:</p>
              <a href="https://www.instagram.com/professsorasebastiana/" className="fw-bold">@professsorasebastiana</a>
            </div>

            <div className="mt-2">
              <a href="/" className="d-block mb-2">Políticas de Privacidade</a>
              <p className="text-white-50 small mb-0">Todos os direitos reservados &copy; 2026</p>
            </div>
          </div>

          {/* Coluna 3: Navegação Interna do Portal, Contato e Selo/Card */}
          <div className="col-12 col-md-4 d-flex flex-column gap-4">
            {/* Links internos com "/#..." garantem o retorno às seções da Home mesmo a partir de outras páginas */}
            <ul className="list-unstyled d-flex flex-column gap-2 m-0 text-white-50">
              <li><a href="/#Noticias">• Notícias</a></li>
              <li><a href="/#calendario">• Calendário</a></li>
              <li><a href="/#podcast">• Podcast</a></li>
              <li><a href="/#Sobre-nos">• Sobre Nós</a></li>
              <li><Link to="/wiki">• Wiki &amp; Ajuda</Link></li>
              <li><Link to="/login">• Sistema EEPSAS</Link></li>
              {/* Atalho direto de contato via WhatsApp oficial (funciona em qualquer navegador sem exigir app de e-mail) */}
              <li>
                <a href={SCHOOL_WHATSAPP_URL} target="_blank" rel="noopener noreferrer">
                  • Fale Conosco
                </a>
              </li>
            </ul>

            {/* Caixa "BEM VINDO A JAGUARAÇU" */}
            <div className="portal-footer__badge">
              <span className="fw-bold small text-white">BEM-VINDO<br />A JAGUARAÇU</span>
            </div>
          </div>

        </div>

        {/* Frase de Impacto Grande na Base */}
        <div className="portal-footer__quote">
          <div className="col-12 text-center text-md-start">
            <h1 className="m-0">
              “Nascemos anônimos, para construir nosso Legado.”
            </h1>
          </div>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
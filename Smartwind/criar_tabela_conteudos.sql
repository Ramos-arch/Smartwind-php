-- Tabela para armazenar conteúdos editáveis das páginas
CREATE TABLE IF NOT EXISTS `conteudos_paginas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pagina` varchar(50) NOT NULL,
  `secao` varchar(100) NOT NULL,
  `campo` varchar(100) NOT NULL,
  `conteudo` text NOT NULL,
  `data_atualizacao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pagina_secao_campo` (`pagina`, `secao`, `campo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Inserir conteúdos padrão da página index
INSERT INTO `conteudos_paginas` (`pagina`, `secao`, `campo`, `conteudo`) VALUES
('index', 'carousel', 'slide1_titulo', 'EFICIÊNCIA, SUSTENTABILIDADE E ECONOMIZAR!'),
('index', 'carousel', 'slide1_texto', 'Perfeito para empresas que desejam conforto térmico e economia financeira. Com o ar-condicionado SmartWind alimentado a energia solar, sua empresa reduz significativamente a conta de luz e contribui para a sustentabilidade. do ecossistema. Maior eficiência energética e sustentabilidade para a sua empresa.'),
('index', 'carousel', 'slide2_titulo', 'POR QUE DECIDIMOS REALIZAR ESSA AÇÃO?'),
('index', 'carousel', 'slide2_texto', 'Nossa proposta é promover uma transformação importante ao trocar a energia tradicional por uma alternativa mais eficiente e sustentável: a energia solar fotovoltaica. Essa mudança possibilita uma redução significativa de custos, além de oferecer maior independência energética. O investimento proporciona um retorno financeiro sustentável, simultaneamente produz benefícios ambientais de longa duração.'),
('index', 'sobre', 'titulo', 'Sobre Nós'),
('index', 'sobre', 'texto', 'A Smart Wind é uma empresa especializada na instalação e manutenção de sistemas de ar-condicionado movidos a energia solar. Empregamos energia limpa em nossos serviços para diminuir os custos dos nossos clientes, assegurar a sustentabilidade e o conforto térmico, além de proporcionar condições energéticas mais vantajosas.'),
('index', 'marcas', 'titulo', 'Marcas com qual TRABALHAMOS'),
('index', 'marcas', 'texto', 'Somos habilitados em todas as marcas de ar-condicionado e ESPECIALIZADAS nas PRINCIPAIS MARCAS do mercado.');

-- Inserir conteúdos padrão da página produtos
INSERT INTO `conteudos_paginas` (`pagina`, `secao`, `campo`, `conteudo`) VALUES
('produtos', 'plano1', 'titulo', 'MANUTENÇÃO E INSTALAÇÃO'),
('produtos', 'plano1', 'texto', 'Nosso plano oferece INSTALAÇÃO E MANUTENÇÃO dos aparelhos em sua empresa, garantindo tudo que sua empresa precisa para que os ar-condicionados de sua corporação mantenha-se em pleno funcionamento, utilizando-se da energia solar. Entrgando:'),
('produtos', 'plano1', 'item1', 'instalação especializada'),
('produtos', 'plano1', 'item2', 'manutenção a cada dois meses'),
('produtos', 'plano1', 'item3', 'revisão anual com limpeza'),
('produtos', 'plano1', 'item4', 'manutenção preventiva'),
('produtos', 'plano2', 'titulo', 'PLACAS SOLARES'),
('produtos', 'plano2', 'texto', 'Além disso, o plano também inclui uma parceria da SmartWind com a empresa de eneriga solar de taubaté SOLAR FUTURO. Assim, empresas que assinarem nossos serviço, receberão descontos de até 30% na aquicisão de quaisquer placas solares com a empresa da SOLAR.'),
('produtos', 'plano2', 'item1', 'Parceria exclusiva com a SOLAR FUTURO'),
('produtos', 'plano2', 'item2', 'Descontos de até 30% na compra das placas'),
('produtos', 'plano2', 'item3', 'Atendimento especializado para empresas'),
('produtos', 'plano2', 'item4', 'Economia na implantação de energia solar'),
('produtos', 'plano3', 'titulo', 'COMPRA DE AR-CONDICIONADO'),
('produtos', 'plano3', 'texto', 'E por fim, o nosso serviço também oferece auxílio na COMPRA DE AR-CONDICIONADO, por meio de uma colaboração entre a SmartWind e a empresa TAUBATEAR. Assim, asqueles que assinarem o serviço receberão descontos exclusivos em todas as compras realizadas na TAUBATEAR.'),
('produtos', 'plano3', 'item1', 'Parceria oficial com a TAUBATEAR'),
('produtos', 'plano3', 'item2', 'Descontos exclusivos em todos os aparelhos'),
('produtos', 'plano3', 'item3', 'Facilidade na compra e suporte especializado'),
('produtos', 'plano3', 'item4', 'Ideal para empresas renovarem a climatização');

-- Inserir conteúdos padrão da página contato
INSERT INTO `conteudos_paginas` (`pagina`, `secao`, `campo`, `conteudo`) VALUES
('contato', 'formulario', 'titulo', 'Envie sua mensagem'),
('contato', 'formulario', 'placeholder_nome', 'Nome'),
('contato', 'formulario', 'placeholder_email', 'E-Mail'),
('contato', 'formulario', 'placeholder_orcamento', 'Orçamento Inicial (R$)'),
('contato', 'formulario', 'placeholder_mensagem', 'Digite uma mensagem...'),
('contato', 'formulario', 'label_arquivo', 'Envie seu arquivo:'),
('contato', 'formulario', 'botao_enviar', 'Enviar Mensagem'),
('contato', 'info', 'titulo', 'Smartwind'),
('contato', 'info', 'texto_intro', 'Entre em contato conosco escolhendo qual a melhor forma, seja via telefone, e-mail ou formulário!'),
('contato', 'info', 'endereco', 'Av. Itália, 412\nJardim das Nações\nTaubaté / SP'),
('contato', 'info', 'email', 'smartwind@gmail.com.br'),
('contato', 'info', 'whatsapp', '(13) 3227-4067'),
('contato', 'info', 'horario', 'Segunda a Sexta, das 08h00 às 18h00.');


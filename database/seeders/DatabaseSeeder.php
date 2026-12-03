<?php

namespace Database\Seeders;

use App\Models\CatalogEntry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Irmão do Jorel', 'series', 'Animação original brasileira criada por Juliano Enrico, exibida na TV e em plataformas digitais.', 2014, 'Em exibição', 'Comédia', '2D', 'Cartoon Network', null, 'Juliano Enrico', true],
            ['Peixonauta', 'series', 'Série infantil brasileira sobre Peixonauta, Marina e Zico em missões de proteção ambiental.', 2009, 'Concluída', 'Infantil', 'Animação 2D', 'TV Brasil', 'TV PinGuim', null, true],
            ['Tromba Trem', 'series', 'Série de animação brasileira que acompanha um elefante e uma anta em aventuras pela América do Sul.', 2010, 'Concluída', 'Aventura', 'Animação 2D', 'TV Cultura', 'Copa Studio', null, true],
            ['O Show da Luna!', 'series', 'Série brasileira de animação infantil protagonizada por uma menina curiosa que explora perguntas sobre o mundo.', 2014, 'Concluída', 'Infantil educativo', 'Animação 2D', 'TV PinGuim', 'TV PinGuim', 'Célia Catunda', false],
            ['Meu AmigãoZão', 'series', 'Série de animação brasileira sobre as aventuras de três crianças e seus amigos imaginários.', 2009, 'Concluída', 'Infantil', 'Animação 2D', 'Discovery Kids', '2D Lab', null, false],
            ['Historietas Assombradas', 'series', 'Série brasileira de animação que mistura humor e histórias de fantasia.', 2013, 'Concluída', 'Comédia e fantasia', 'Animação 2D', 'Cartoon Network', 'Glaz Entretenimento', 'Victor-Hugo Borges', false],
            ['O Menino e o Mundo', 'films', 'Animação brasileira em longa-metragem dirigida por Alê Abreu, que acompanha a viagem de um menino.', 2013, 'Lançado', 'Drama', 'Animação 2D', 'Cinema', 'Filmes do Zé', 'Alê Abreu', true],
            ['Uma História de Amor e Fúria', 'films', 'Filme de animação brasileiro que atravessa diferentes períodos da história do país.', 2013, 'Lançado', 'Drama histórico', 'Animação 2D', 'Cinema', 'Buriti Filmes', 'Luiz Bolognesi', true],
            ['Tito e os Pássaros', 'films', 'Longa-metragem brasileiro sobre uma criança que tenta criar uma cura para o medo.', 2018, 'Lançado', 'Animação', 'Animação 2D', 'Cinema', 'Bits Produções', 'Gustavo Steinberg', true],
            ['Brichos', 'films', 'Animação brasileira em 3D ambientada em uma cidade habitada por animais.', 2007, 'Lançado', 'Infantil', 'Animação 3D', 'Cinema', 'Tecnokena', null, true],
            ['Perlimps', 'films', 'Longa-metragem brasileiro de animação dirigido por Alê Abreu.', 2022, 'Lançado', 'Aventura', 'Animação', 'Cinema', 'Buriti Filmes', 'Alê Abreu', false],
            ['Lino: Uma Aventura de Sete Vidas', 'films', 'Longa-metragem brasileiro de animação sobre um animador que vive uma transformação inesperada.', 2017, 'Lançado', 'Comédia e aventura', 'Animação 3D', 'Cinema', 'StartAnima', 'Rafael Ribas', false],
            ['Grilo Feliz e os Insetos Gigantes', 'films', 'Longa-metragem brasileiro de animação com personagens do universo de O Grilo Feliz.', 2009, 'Lançado', 'Infantil', 'Animação 3D', 'Cinema', null, null, false],
            ['Chef Jack: O Cozinheiro Aventureiro', 'films', 'Longa-metragem brasileiro de animação sobre um chef que parte em uma aventura culinária.', 2023, 'Lançado', 'Aventura', 'Animação 3D', 'Cinema', 'Glaz Entretenimento', null, false],
            ['Guida', 'shorts', 'Curta-metragem de animação dirigido por Rosana Urbes.', 2014, 'Lançado', 'Drama', 'Animação 2D', 'Festivais', null, 'Rosana Urbes', false],
            ['Vida Maria', 'shorts', 'Curta-metragem brasileiro de animação dirigido por Márcio Ramos.', 2006, 'Lançado', 'Drama', 'Animação 3D', 'Festivais', null, 'Márcio Ramos', false],
            ['Dossiê Rê Bordosa', 'shorts', 'Curta documental brasileiro que utiliza animação para abordar a personagem criada por Angeli.', 2008, 'Lançado', 'Documentário', 'Animação', 'Festivais', null, 'César Cabral', false],
            ['Animação pioneira brasileira', 'classics', 'Marco histórico da memória da animação nacional; detalhes editoriais aguardam fontes documentais.', 1917, 'Arquivo histórico', 'Histórico', 'Recortes animados', 'Arquivo', null, null, false],
            ['Sinfonia Amazônica', 'classics', 'Longa-metragem de animação brasileiro dirigido por Anélio Latini Filho, importante marco da história da animação nacional.', 1953, 'Arquivo histórico', 'Fantasia', 'Animação 2D', 'Cinema', null, 'Anélio Latini Filho', false],
            ['Cassiopeia', 'classics', 'Longa-metragem brasileiro de ficção científica produzido com animação digital.', 1996, 'Arquivo histórico', 'Ficção científica', 'Animação 3D', 'Cinema', null, null, false],
            ['Turma da Mônica', 'comics', 'Personagens criados por Maurício de Sousa em uma das histórias em quadrinhos brasileiras de maior circulação.', 1959, 'Publicação ativa', 'Aventura', 'Quadrinhos', 'Editora', null, 'Maurício de Sousa', true],
            ['O Menino Maluquinho', 'comics', 'Personagem e série de histórias criados pelo cartunista Ziraldo.', 1980, 'Publicada', 'Infantil', 'Quadrinhos', null, null, 'Ziraldo', true],
            ['Pererê', 'comics', 'Quadrinhos criados por Ziraldo com personagens inspirados no folclore brasileiro.', 1960, 'Clássico', 'Fantasia', 'Quadrinhos', null, null, 'Ziraldo', true],
            ['Combo Rangers', 'comics', 'Quadrinhos de super-heróis brasileiros criados por Fábio Yabu.', 2000, 'Publicada', 'Super-herói', 'Mangá nacional', 'Panini', null, 'Fábio Yabu', true],
            ['Jeremias: Pele', 'comics', 'Graphic novel brasileira da série Jeremias, criada por Rafael Calça e Jefferson Costa.', 2018, 'Publicada', 'Drama', 'Graphic novel', 'Panini', null, 'Rafael Calça e Jefferson Costa', false],
            ['Astronauta: Magnetar', 'comics', 'Graphic novel brasileira que apresenta uma aventura do personagem Astronauta, de Maurício de Sousa.', 2012, 'Publicada', 'Ficção científica', 'Graphic novel', 'Panini', null, 'Danilo Beyruth', false],
            ['Piratas do Tietê', 'comics', 'Série brasileira de quadrinhos criada por Laerte Coutinho.', null, 'Publicada', 'Humor', 'Quadrinhos', null, null, 'Laerte Coutinho', false],
            ['Turma da Mônica Jovem', 'manga', 'Série brasileira de quadrinhos com os personagens da Turma da Mônica em versões adolescentes e linguagem visual inspirada no mangá.', 2008, 'Publicação ativa', 'Aventura', 'Mangá brasileiro', 'Editora', null, 'Maurício de Sousa Produções', false],
            ['Holy Avenger', 'manga', 'Série brasileira de fantasia em quadrinhos, criada por Marcelo Cassaro e Érica Awano.', 1999, 'Concluída', 'Fantasia', 'Mangá brasileiro', 'Editora', null, 'Marcelo Cassaro e Érica Awano', false],
            ['Vitral', 'manga', 'Graphic novel brasileira com influência estética do mangá, criada por Érica Awano e J. M. Trevisan.', null, 'Publicada', 'Fantasia', 'Mangá brasileiro', 'Editora', null, 'Érica Awano e J. M. Trevisan', false],
            ['Mundo Torajo', 'channels', 'Canal brasileiro de animações independentes e histórias autorais. Informação em verificação editorial.', null, 'Ativo', 'Animação independente', 'Digital', 'YouTube', null, null, false],
            ['Gato Galáctico', 'channels', 'Conteúdo infantil brasileiro com personagens e narrativas em formato audiovisual animado.', null, 'Ativo', 'Infantil', 'Animação digital', 'YouTube', null, null, false],
            ['Turma da Mônica', 'channels', 'Canal oficial com animações e conteúdos da Turma da Mônica.', null, 'Ativo', 'Personagens e séries', 'Animação digital', 'YouTube', 'Maurício de Sousa Produções', 'Maurício de Sousa', false],
            ['Mundo Bita', 'channels', 'Canal de conteúdo infantil musical com personagens e vídeos animados.', null, 'Ativo', 'Musical infantil', 'Animação digital', 'YouTube', 'Mr. Plot', null, false],
            ['Galinha Pintadinha', 'channels', 'Canal de animações musicais infantis criado no Brasil.', null, 'Ativo', 'Musical infantil', 'Animação 3D', 'YouTube', 'Bromelia Produções', null, false],
            ['O Show da Luna!', 'channels', 'Canal relacionado à série brasileira de animação infantil O Show da Luna!.', null, 'Ativo', 'Infantil educativo', 'Animação 2D', 'YouTube', 'TV PinGuim', null, false],
            ['Peixonauta', 'channels', 'Canal relacionado à série brasileira de animação Peixonauta.', null, 'Ativo', 'Infantil e aventura', 'Animação 2D', 'YouTube', 'TV PinGuim', null, false],
            ['Irmão do Jorel', 'channels', 'Canal de conteúdos oficiais da série brasileira Irmão do Jorel.', null, 'Ativo', 'Comédia e série autoral', 'Animação 2D', 'YouTube', 'Copa Studio', 'Juliano Enrico', false],
            ['Historietas Assombradas', 'channels', 'Canal de conteúdos relacionados à série brasileira Historietas Assombradas.', null, 'Ativo', 'Comédia e fantasia', 'Animação 2D', 'YouTube', 'Glaz Entretenimento', 'Victor-Hugo Borges', false],
            ['Ticolicos', 'channels', 'Canal brasileiro de conteúdo infantil com personagens e histórias animadas.', null, 'Ativo', 'Infantil educativo', 'Animação digital', 'YouTube', null, null, false],
            ['3Palavrinhas', 'channels', 'Canal brasileiro de músicas infantis apresentado com personagens animados.', null, 'Ativo', 'Musical infantil', 'Animação 3D', 'YouTube', null, null, false],
            ['Any Malu', 'channels', 'Canal e personagem de animação brasileira com humor e linguagem de internet.', null, 'Ativo', 'Comédia e web animação', 'Animação 2D', 'YouTube', 'Combo Studio', null, false],
            ['Turma do Seu Lobato', 'channels', 'Canal brasileiro de músicas e histórias infantis com personagens animados.', null, 'Ativo', 'Musical infantil', 'Animação digital', 'YouTube', null, null, false],
            ['Bob Zoom', 'channels', 'Canal brasileiro de música e entretenimento infantil com personagem animado.', null, 'Ativo', 'Musical infantil', 'Animação 3D', 'YouTube', null, null, false],
            ['Turma da Batatinha', 'channels', 'Canal indicado para catalogação de animação brasileira independente; dados do projeto aguardam verificação editorial.', null, 'Em verificação', 'Animação independente', null, 'YouTube', null, null, false],
            ['Cidade Lareli', 'channels', 'Canal indicado para catalogação de animação brasileira independente; dados do projeto aguardam verificação editorial.', null, 'Em verificação', 'Animação independente', null, 'YouTube', null, null, false],
            ['Circo de Dekka', 'channels', 'Canal indicado para catalogação de animação brasileira independente; dados do projeto aguardam verificação editorial.', null, 'Em verificação', 'Animação independente', null, 'YouTube', null, null, false],
            ['Brubs', 'channels', 'Canal indicado para catalogação de animação brasileira independente; dados do projeto aguardam verificação editorial.', null, 'Em verificação', 'Animação independente', null, 'YouTube', null, null, false],
            ['Eyz', 'channels', 'Canal indicado para catalogação de animação brasileira independente; dados do projeto aguardam verificação editorial.', null, 'Em verificação', 'Animação independente', null, 'YouTube', null, null, false],
            ['Blazezita', 'channels', 'Canal indicado para catalogação de animação brasileira independente; dados do projeto aguardam verificação editorial.', null, 'Em verificação', 'Animação independente', null, 'YouTube', null, null, false],
            ['Birdo Studio', 'channels', 'Canal para catalogação de vídeos e trabalhos do estúdio brasileiro Birdo; endereço oficial aguarda verificação.', null, 'Em verificação', 'Estúdio e bastidores', 'Animação', 'YouTube', 'Birdo Studio', null, false],
            ['Copa Studio', 'channels', 'Canal para catalogação de vídeos e trabalhos do estúdio brasileiro Copa Studio; endereço oficial aguarda verificação.', null, 'Em verificação', 'Estúdio e bastidores', 'Animação', 'YouTube', 'Copa Studio', null, false],
            ['TV PinGuim', 'channels', 'Canal para catalogação de vídeos e trabalhos do estúdio brasileiro TV PinGuim; endereço oficial aguarda verificação.', null, 'Em verificação', 'Estúdio e bastidores', 'Animação', 'YouTube', 'TV PinGuim', null, false],
            ['Wendel Bezerra', 'dubbers', 'Profissional brasileiro de dublagem conhecido por grandes personagens e trabalhos em animação.', null, null, null, null, null, null, null, true],
            ['Guilherme Briggs', 'dubbers', 'Ator e dublador brasileiro com carreira em animações, séries e cinema.', null, null, null, null, null, null, null, true],
            ['Cecília Lemes', 'dubbers', 'Profissional brasileira de dublagem associada a personagens de animação e produções audiovisuais.', null, null, null, null, null, null, null, true],
            ['Úrsula Bezerra', 'dubbers', 'Atriz e dubladora brasileira com trabalhos em animações e produções audiovisuais.', null, null, null, null, null, null, null, false],
            ['Orlando Drummond', 'dubbers', 'Ator e dublador brasileiro, lembrado por uma longa carreira em dublagem.', null, null, null, null, null, null, null, false],
            ['Marco Ribeiro', 'dubbers', 'Ator e dublador brasileiro com trabalhos em animação, cinema e televisão.', null, null, null, null, null, null, null, false],
            ['Copa Studio', 'studios', 'Estúdio brasileiro de animação responsável por produções para televisão e plataformas digitais.', null, null, 'Animação 2D', null, null, null, null, true],
            ['TV PinGuim', 'studios', 'Estúdio brasileiro conhecido pela produção de séries e especiais de animação.', null, null, 'Animação 2D', null, null, null, null, true],
            ['Birdo Studio', 'studios', 'Estúdio brasileiro de animação e produção audiovisual.', null, null, 'Animação 2D e 3D', null, null, null, null, false],
            ['Animaking', 'studios', 'Estúdio brasileiro de animação com atuação em produções audiovisuais.', null, null, 'Animação', null, null, null, null, false],
            ['Split Studio', 'studios', 'Estúdio brasileiro de animação e produção visual.', null, null, 'Animação', null, null, null, null, false],
            ['Alê Abreu', 'creators', 'Diretor, ilustrador e criador brasileiro associado à animação cinematográfica nacional.', null, null, null, 'Animação 2D', null, null, null, true],
            ['Maurício de Sousa', 'creators', 'Cartunista e criador brasileiro da Turma da Mônica, com amplo legado em quadrinhos e animação.', null, null, null, 'Quadrinhos', null, null, null, true],
            ['Ziraldo', 'creators', 'Cartunista, escritor e criador brasileiro conhecido por personagens e obras do universo infantil.', null, null, null, 'Quadrinhos', null, null, null, true],
            ['Rosana Urbes', 'creators', 'Animadora e diretora brasileira, criadora do curta de animação Guida.', null, null, null, 'Animação', null, null, null, false],
            ['Juliano Enrico', 'creators', 'Criador brasileiro associado à série de animação Irmão do Jorel.', null, null, null, 'Animação 2D', null, null, null, false],
            ['Victor-Hugo Borges', 'creators', 'Criador e diretor brasileiro associado a Historietas Assombradas.', null, null, null, 'Animação', null, null, null, false],
            ['As primeiras experiências', 'timeline', 'O acervo registra o início da animação brasileira com foco em documentação histórica e fontes verificáveis.', 1917, 'Marco histórico', null, null, null, null, null, false],
            ['Cinema de animação nacional', 'timeline', 'O cinema brasileiro amplia o uso da animação em curtas e longas-metragens ao longo do século XX e XXI.', 1985, 'Marco histórico', null, null, null, null, null, false],
            ['Animação para o público infantil', 'timeline', 'Séries e especiais brasileiros passam a integrar cada vez mais a televisão e os canais digitais.', 2009, 'Marco histórico', null, null, null, null, null, false],
            ['Animação independente em plataformas digitais', 'timeline', 'Criadores independentes ampliam a produção e circulação de animações brasileiras na internet.', 2014, 'Marco histórico', null, null, null, null, null, false],
            ['Sinfonia Amazônica chega aos cinemas', 'timeline', 'Lançamento de Sinfonia Amazônica, marco pioneiro do longa-metragem de animação brasileiro.', 1953, 'Marco histórico', 'História da animação', null, null, null, 'Anélio Latini Filho', false],
            ['Novas linguagens no curta de animação', 'timeline', 'Curtas brasileiros exploram técnicas, narrativas e circulação em festivais e plataformas digitais.', 2006, 'Marco histórico', 'Curta-metragem', null, null, null, null, false],
            ['Animação brasileira em plataformas digitais', 'timeline', 'Canais e criadores independentes ampliam a publicação de animação brasileira na internet.', 2014, 'Marco histórico', 'Web animação', null, 'YouTube', null, null, false],
        ];

        foreach ($items as $index => $item) {
            [$title, $type, $summary, $year, $status, $genre, $technique, $platform, $studio, $creator, $verified] = $item;
            $slug = Str::slug($title);
            $existing = CatalogEntry::where('slug', $slug)->first();
            if ($existing && $existing->type !== $type) {
                $slug .= '-'.$type;
            }

            CatalogEntry::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'type' => $type,
                    'summary' => $summary,
                    'description' => $summary,
                    'accent' => ['#ffb52e', '#36b7a0', '#b8d8ff', '#ff7a59'][$index % 4],
                    'year' => $year,
                    'status' => $status,
                    'genre' => $genre,
                    'technique' => $technique,
                    'platform' => $platform,
                    'studio' => $studio,
                    'creator' => $creator,
                    'verified' => $verified,
                    'featured' => in_array($title, ['Irmão do Jorel', 'O Menino e o Mundo', 'Tromba Trem', 'Turma da Mônica', 'Copa Studio'], true),
                    'sources' => [],
                ]
            );
        }
    }
}

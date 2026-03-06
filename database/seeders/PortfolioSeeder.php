<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Setting;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data to avoid duplicates
        Project::truncate();
        Skill::truncate();
        Setting::truncate();

        // Projects
        $projects = [
            [
                'title' => 'Edificar - Gestão de Obras',
                'description' => 'Sistema completo de gestão de obras e construção civil com controlo de materiais, orçamentos, mão-de-obra e relatórios em tempo real.',
                'technologies' => 'Laravel, MySQL, Bootstrap, Charts.js',
                'icon' => 'fas fa-building',
                'url' => 'http://146.235.224.99/edificar',
                'sort_order' => 1
            ],
            [
                'title' => 'TuDok - Plataforma Comercial',
                'description' => 'Plataforma de gestão comercial com PDV, controlo de estoque, faturação e dashboard analítico para pequenas e médias empresas.',
                'technologies' => 'Laravel, Vue.js, MySQL, API REST',
                'icon' => 'fas fa-store',
                'url' => 'http://146.235.224.99/tudok',
                'sort_order' => 2
            ],
            [
                'title' => 'ReproSys - Sistema Reprodutivo',
                'description' => 'Sistema de gestão de saúde reprodutiva e maternidade com registo de pacientes, consultas, exames e geração automática de relatórios.',
                'technologies' => 'Laravel, PHP, MySQL, PDF Gen',
                'icon' => 'fas fa-sync-alt',
                'url' => 'http://146.235.224.99/reprosys',
                'sort_order' => 3
            ],
            [
                'title' => 'Zalala Beach Bar',
                'description' => 'Website institucional e sistema de reservas para o Zalala Beach Bar com galeria de fotos, menu digital e gestão de eventos.',
                'technologies' => 'PHP, JavaScript, Bootstrap, MySQL',
                'icon' => 'fas fa-umbrella-beach',
                'url' => 'http://146.235.224.99/zalala-beach-bar',
                'sort_order' => 4
            ],
            [
                'title' => 'Maternidade Plus',
                'description' => 'Plataforma de gestão hospitalar para maternidades com acompanhamento de pacientes, partos, consultas pré-natais e relatórios clínicos.',
                'technologies' => 'Laravel, MySQL, Chart.js, Bootstrap',
                'icon' => 'fas fa-baby',
                'url' => 'http://146.235.224.99/maternidade_plus',
                'sort_order' => 5
            ],
            [
                'title' => '30 Segundos',
                'description' => 'Aplicação web interativa com funcionalidades em tempo real, integração de APIs e experiência de utilizador fluida e responsiva.',
                'technologies' => 'JavaScript, PHP, API REST, CSS3',
                'icon' => 'fas fa-bolt',
                'url' => 'http://146.235.224.99/30segundos',
                'sort_order' => 6
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }

        // Services (stored as Skills for now)
        $services = [
            [
                'title' => 'Sistemas Web & ERP',
                'description' => 'Desenvolvimento de plataformas robustas, dashboards administrativos e sistemas de gestão empresarial (ERP/CRM) focados em performance e escalabilidade.',
                'icon' => 'fas fa-laptop-code',
                'sort_order' => 1
            ],
            [
                'title' => 'Design Gráfico',
                'description' => 'Criação de identidade visual profissional, logotipos memoráveis, flyers impactantes, cartões de visita, banners para redes sociais e materiais promocionais personalizados.',
                'icon' => 'fas fa-palette',
                'sort_order' => 2
            ],
            [
                'title' => 'Apps & PWAs',
                'description' => 'Criação de aplicativos móveis e Progressive Web Apps otimizados para uma experiência fluida e nativa em qualquer dispositivo, online ou offline.',
                'icon' => 'fas fa-mobile-alt',
                'sort_order' => 3
            ],
            [
                'title' => 'Consultoria & Personalização',
                'description' => 'Apoio estratégico na escolha de tecnologias, personalização de sistemas existentes, infraestrutura cloud e arquitetura escalável para o sucesso do seu projeto.',
                'icon' => 'fas fa-lightbulb',
                'sort_order' => 4
            ],
        ];

        foreach ($services as $service) {
            Skill::create($service);
        }

        // Settings
        $settings = [
            ['key' => 'hero_title', 'value' => 'Transformando ideias em soluções digitais de impacto', 'type' => 'text'],
            ['key' => 'hero_subtitle', 'value' => 'Full Stack Developer, Designer Gráfico & Especialista em Sistemas Empresariais. Criando experiências digitais que conectam tecnologia, design e eficiência para impulsionar o seu negócio.', 'type' => 'textarea'],
            ['key' => 'contact_email', 'value' => 'filipedomingos198@gmail.com', 'type' => 'email'],
            ['key' => 'contact_whatsapp', 'value' => '+258 84 724 0296', 'type' => 'text'],
            ['key' => 'contact_phone', 'value' => '+258 86 213 4230', 'type' => 'text'],
            ['key' => 'contact_location', 'value' => 'Quelimane, Moçambique', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}

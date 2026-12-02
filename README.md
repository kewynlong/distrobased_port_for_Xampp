# 🐧 DistroBased

> **O "DistroWatch brasileiro" que faltava** — um site em PHP para explorar, comparar e descobrir distribuições GNU/Linux 🇧🇷

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-GPLv3-blue?style=for-the-badge&logo=gnu&logoColor=white)
![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen?style=for-the-badge)

---

## 📖 Sobre o projeto

**DistroBased** é uma plataforma web inspirada no [DistroWatch](https://distrowatch.com/) que permite aos usuários **descobrir, comparar e avaliar distribuições GNU/Linux** de forma simples, rápida e (quase) sem sofrimento.

Chega de abrir 47 abas no navegador para descobrir se aquela distro "leve para PCs antigos" roda no seu Pentium 4 com 512MB de RAM. Aqui você encontra tudo em um só lugar. 🚀

> _"Eu uso Arch, by the way."_ — Todo usuário de Linux, em algum momento.

---

## ✨ Funcionalidades

- 🔍 **Catálogo completo** de distribuições (Debian-based, Arch-based, RPM-based, etc.)
- 📊 **Ranking de popularidade** (estilo HPD — Hits Per Day do DistroWatch)
- 🧮 **Comparador de distros** lado a lado
- 🏷️ **Filtros por** gerenciador de pacotes, ambiente gráfico, arquitetura e público-alvo
- ⭐ **Avaliações e reviews** da comunidade
- 📰 **Feed de notícias** e lançamentos (releases)
- 🎨 **Interface responsiva** (funciona até no navegador do Trisquel, prometo)
- 🛡️ **Painel administrativo** para gerenciar o catálogo

---

## 🚀 Tecnologias

| Camada | Tecnologia |
|--------|-----------|
| Back-end | PHP 8.x |
| Banco de dados | MySQL / MariaDB |
| Front-end | HTML5, CSS3, JavaScript (vanilla) |
| Servidor | Apache / Nginx |
| Versionamento | Git + GitHub |

---

## 📁 Estrutura do projeto

distrobased/
├── public/ # Raiz pública (DocumentRoot)
│ ├── index.php
│ ├── assets/
│ └── uploads/
├── app/
│ ├── Controllers/
│ ├── Models/
│ ├── Views/
│ └── Helpers/
├── config/
│ └── config.example.php
├── database/
│ ├── schema.sql
│ └── seeds.sql
├── tests/
└── README.md


## 🤝 Como contribuir

1. Faça um **fork** do projeto 🍴
2. Crie uma branch para sua feature: `git checkout -b feature/minha-distro-favorita`
3. Commit suas mudanças: `git commit -m "feat: adiciona suporte a NixOS"`
4. Push para a branch: `git push origin feature/minha-distro-favorita`
5. Abra um **Pull Request** 🚀

> 💡 Dica compile o  Gentoo.

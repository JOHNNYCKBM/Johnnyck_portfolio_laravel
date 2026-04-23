@extends('layouts.app')


@section('content')

@include('partials.header')

    <!-- Section Hero / Accueil -->
    <section id="accueil" class="hero bg-black">
      <div class="container">
        <div class="hero-content">
          <div class="hero-text">
            <span class="tagline"
              >Développeur de solutions technologiques & IA</span
            >
            <h1>Johnnyck</h1>
            <p>
              Je conçois des solutions technologiques basées sur l’intelligence
              artificielle et le développement logiciel. Étudiant en IA, je
              travaille sur des projets qui combinent programmation, analyse de
              données et innovation afin de créer des outils numériques utiles
              et performants.
            </p>
            <div class="cta-buttons">
              <a href="#projets" class="btn">Découvrir mes réalisations</a>
              <a href="#contact" class="btn btn-outline">Échangeons ensemble</a>
            </div>
          </div>
          <div class="hero-image">
            <div class="profile-image">
              <img
              src="{{ asset('images/im2.png') }}"
              alt="Johnnyck - Développeur Full Stack"
              class="about-img"
            />
              
            </div>
          </div>
        </div>
      </div>
    </section>

  <!-- Section Projets -->
<section id="projets" class="projects bg-yellow">
  <div class="container">
    <h2>Mes Projets</h2>

    <div class="projects-grid">

      @forelse($projects as $project)
      <div class="project-card">
        <div class="project-content">

          <h3>{{ $project->title }}</h3>

          <p>{{ $project->description }}</p>

          <!-- Technologies -->
          <div class="project-tech">
            @foreach(explode(',', $project->technologies) as $tech)
              <span class="tech-tag">{{ trim($tech) }}</span>
            @endforeach
          </div>

          <!-- Liens -->
          <div class="project-links">
            @if($project->demo)
              <a href="{{ $project->demo }}" class="btn" target="_blank">Voir le projet</a>
            @endif

            @if($project->github)
              <a href="{{ $project->github }}" class="btn btn-outline" target="_blank">
                Code GitHub
              </a>
            @endif
          </div>

        </div>
      </div>
      @empty
        <p>Aucun projet pour le moment.</p>
      @endforelse

    </div>
  </div>
</section>

    <!-- Section À propos -->
    <section id="apropos" class="about bg-black">
      <div class="container">
        <h2>Mon Parcours</h2>

        <div class="about-content">
          <div class="about-image">
            <img
              src="{{ asset('images/im3.png') }}"
              alt="Johnnyck au travail"
              class="about-img"
            />
          </div>
          <div class="about-text">
            <p style="text-align: justify" id="para">
              Mon parcours s’inscrit à la croisée du développement
              technologique, de la recherche scientifique et de
              l’entrepreneuriat. En tant qu’étudiant en Intelligence
              Artificielle, je m’intéresse à la conception de solutions
              numériques capables de résoudre des problèmes concrets dans
              différents domaines.
            </p>
            <p style="text-align: justify" id="para">
              Au fil de mes projets, j’ai développé des compétences en
              développement web, en conception de systèmes informatiques et en
              analyse de données. Mon objectif ne se limite pas uniquement à la
              création de sites web, mais s’étend à la recherche et au
              développement de technologies innovantes basées sur l’intelligence
              artificielle.
            </p>
            <p style="text-align: justify" id="para">
              En parallèle, j’adopte également une vision entrepreneuriale :
              transformer les idées technologiques en solutions utiles pour la
              société, notamment dans les domaines du numérique, de l’éducation,
              du sport et des services digitaux.
            </p>
            <p style="text-align: justify" id="para">
              Mon ambition est de contribuer au développement technologique en
              Afrique en concevant des systèmes intelligents, accessibles et
              capables d’avoir un impact réel dans la vie quotidienne.
            </p>
          </div>
        </div>
        <div class="about-details">
          <div class="about-item">
            <div class="about-icon">
              <i class="fas fa-graduation-cap"></i>
            </div>

            <h4>Formation</h4>
            <p>Développement Web, Desktop & Mobile Avancé</p>
            <p>Design UI/UX</p>
          </div>

          <div class="about-item">
            <div class="about-icon">
              <i class="fas fa-briefcase"></i>
            </div>
            <h4>Expérience</h4>
            <p>2 ans en développement web</p>
            <p>2 an en développement Desktop</p>
            <p>1 an en développement mobile</p>
          </div>
          <div class="about-item">
            <div class="about-icon">
              <i class="fas fa-project-diagram"></i>
            </div>
            <h4>Réalisations</h4>
            <p>15+ projets livrés avec succès</p>
            <p>7 clients satisfaits</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section Compétences -->
    <section id="competences" class="skills bg-yellow">
      <div class="container">
        <h2>Mes Compétences</h2>
        <div class="skills-container">
          <!-- Frontend -->
          <div class="skill-category">
            <h3 style="color: #000000">Développement Frontend</h3>
            <ul class="skill-list">
              <li class="skill-item">
                <span class="skill-name">HTML5 / CSS3</span>
                <span>Expert</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="95"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">JavaScript</span>
                <span>Avancé</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="85"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">Bootstrap</span>
                <span>Intermédiaire</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="75"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">Responsive Design</span>
                <span>Expert</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="90"></div>
              </div>
            </ul>
          </div>

          <!-- Backend -->
          <div class="skill-category">
            <h3 style="color: #000000">Développement Backend</h3>
            <ul class="skill-list">
              <li class="skill-item">
                <span class="skill-name">Java</span>
                <span>Avancé</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="85"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">Python</span>
                <span>Intermédiaire</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="70"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">PHP</span>
                <span>Intermédiaire</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="65"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">MySQL / Base de données</span>
                <span>Avancé</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="80"></div>
              </div>
            </ul>
          </div>

          <!-- Design -->
          <div class="skill-category">
            <h3 style="color: #000000">Design & Conception</h3>
            <ul class="skill-list">
              <li class="skill-item">
                <span class="skill-name">Figma</span>
                <span>Avancé</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="80"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">Adobe XD</span>
                <span>Intermédiaire</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="70"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">UI Design</span>
                <span>Avancé</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="85"></div>
              </div>
              <li class="skill-item">
                <span class="skill-name">UX Research</span>
                <span>Intermédiaire</span>
              </li>
              <div class="skill-level">
                <div class="skill-progress" data-width="75"></div>
              </div>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Section Contact -->
    <section id="contact" class="contact bg-yellow">
      <div class="container">
        <h2>Travaillons Ensemble</h2>
        <div class="contact-container">
          <div class="contact-info">
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-envelope"></i>
              </div>
              <div>
                <h3>Email</h3>
                <p>johnnyckbm@gmail.com</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-phone"></i>
              </div>
              <div>
                <h3>Téléphone</h3>
                <p>+243 81 65 89 660</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div>
                <h3>Localisation</h3>
                <p>Lubumbashi, RD Congo</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-briefcase"></i>
              </div>
              <div>
                <h3>Disponibilité</h3>
                <p>Ouvert aux nouvelles collaborations</p>
              </div>
            </div>
          </div>
          <div class="contact-form">
            <form id="contactForm" action="{{ route('contact.store')}}" method="POST">
              @csrf
              <div class="form-group">
                <label for="name">Votre nom</label>
                <input
                  type="text"
                  name="name"
                  id="name"
                  class="form-control"
                  placeholder="Votre nom complet"
                  required
                />
              </div>

              <div class="form-group">
                <label for="email">Votre email</label>
                <input
                  type="email"
                  name="email"
                  id="email"
                  class="form-control"
                  placeholder="votre@email.com"
                  required
                />
              </div>

              <div class="form-group">
                <label for="subject">Sujet du message</label>
                <input
                  type="text"
                  name="subject"
                  id="subject"
                  class="form-control"
                  placeholder="Objet de votre message"
                  required
                />
              </div>

              <div class="form-group">
                <label for="message">Votre message</label>
                <textarea
                  name="message"
                  id="message"
                  class="form-control"
                  placeholder="Décrivez votre projet ou votre demande..."
                  required
                ></textarea>
              </div>

              <div id="form-message" class="form-message"></div>

              <button type="submit" class="btn" id="submit-btn">
                Envoyer mon message
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
    @if(session('success'))
      <p>{{ session('success') }}</p>
      @endif
@include('partials.footer')
@endsection

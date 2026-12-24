
<x-layout>
    <section class="hero">
        <span class="hero-tag">✦ WELCOME TO YOUR STUDENT COMMUNITY</span>

        <h1>Discover Your Potential. Shape Your Future.</h1>

        <p>
            Campus Hub is where ambitious students connect,
            explore opportunities, develop new skills and
            create unforgettable university experiences.
        </p>

        <a href="{{ route('about') }}" class="btn">
            Explore Our Community →
        </a>
    </section>

    <section class="section">
        <h2 class="section-heading">More Than Just A Campus</h2>

        <p class="section-intro">
            We bring students together through learning,
            creativity, teamwork and exciting opportunities.
            Your journey towards something amazing starts here.
        </p>

        <div class="cards">
            <div class="card">
                <div class="card-icon">🎓</div>
                <h3>Student Activities</h3>
                <p>
                    Discover events, competitions and activities
                    that make your university life exciting.
                </p>
            </div>

            <div class="card">
                <div class="card-icon">💡</div>
                <h3>Learn & Grow</h3>
                <p>
                    Develop new skills, explore fresh ideas
                    and become more confident every day.
                </p>
            </div>

            <div class="card">
                <div class="card-icon">🤝</div>
                <h3>Build Connections</h3>
                <p>
                    Meet inspiring people, share experiences
                    and create meaningful friendships.
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="background:#eeebff;">
        <h2 class="section-heading">A Community With A Purpose</h2>

        <p class="section-intro">
            Every student has potential. We provide a place
            where that potential can turn into achievement.
        </p>

        <div class="stats">
            <div class="stat">
                <h3>01</h3>
                <p>Learn Together</p>
            </div>

            <div class="stat">
                <h3>02</h3>
                <p>Grow Together</p>
            </div>

            <div class="stat">
                <h3>03</h3>
                <p>Achieve Together</p>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-heading">Ready To Be Part Of Us?</h2>
        <p class="section-intro">
            Your ideas matter. Your journey matters.
            Let's make your campus experience memorable.
        </p>

        <a href="{{ route('contact') }}" class="btn">
            Join Our Community →
        </a>
    </section>
</x-layout>

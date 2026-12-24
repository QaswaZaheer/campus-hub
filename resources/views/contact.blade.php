
<x-layout>
    <section class="page-banner">
        <h1>Let's Connect!</h1>
        <p>Have an idea or question? We would love to hear from you.</p>
    </section>

    <section class="content-section">
        <div class="contact-grid">

            <div>
                <h2>Get In Touch</h2>

                <p>
                    Whether you want to learn more about our
                    community or share an idea, feel free
                    to contact us.
                </p>

                <div class="info-box">
                    <h3>📧 Email Address</h3>
                    <p>campushub@example.com</p>
                </div>

                <div class="info-box">
                    <h3>📍 Location</h3>
                    <p>University Campus, Mirpur, AJK</p>
                </div>

                <div class="info-box">
                    <h3>🤝 Our Community</h3>
                    <p>Students, ideas and opportunities together.</p>
                </div>
            </div>

            <form class="contact-form" action="#" method="GET">
                <h2>Send A Message</h2>

                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

                <label for="subject">Subject</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    placeholder="What is this about?"
                    required
                >

                <label for="message">Your Message</label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Write your message here..."
                    required
                ></textarea>

                <button type="submit" class="btn">
                    Send Message →
                </button>
            </form>

        </div>
    </section>
</x-layout>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog | Elite Listen Hearing Care</title>
<meta name="description" content="Read hearing care tips, hearing aid price guides, and expert advice from Elite Listen Hearing Care.">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #f4f7f9;
  color: #1f2937;
}

.hero {
  background: linear-gradient(135deg, #ffb347, #006400);
  color: #fff;
  padding: 56px 20px;
  text-align: center;
}

.hero h1 {
  margin: 0 0 10px;
  font-size: 2.2rem;
}

.hero p {
  margin: 0;
  font-size: 1rem;
}

.blog-container {
  width: min(1100px, calc(100% - 32px));
  margin: -24px auto 48px;
}

.eyebrow {
  display: inline-block;
  margin-bottom: 12px;
  background: #fff4d6;
  color: #8a4b00;
  padding: 6px 12px;
  border-radius: 999px;
  font-size: 0.82rem;
  font-weight: 700;
  letter-spacing: 0.02em;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 280px));
  gap: 24px;
  justify-content: center;
}

.card {
  display: block;
  text-decoration: none;
  color: inherit;
  background: #fff;
  border-radius: 16px;
  padding: 24px;
  min-height: 360px;
  box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 18px 38px rgba(15, 23, 42, 0.12);
}

.card.latest {
  background: linear-gradient(135deg, #fff6e8, #f7fff0);
  border: 2px solid #f4a340;
}

.card h2 {
  margin-top: 0;
  color: #006400;
  font-size: 1.25rem;
}

.card p {
  line-height: 1.7;
  margin-bottom: 18px;
}

.read-more {
  display: inline-block;
  background: #006400;
  color: #fff;
  text-decoration: none;
  padding: 10px 16px;
  border-radius: 999px;
  font-weight: 600;
}

.read-more:hover {
  background: #f4a340;
}

.card .read-more {
  margin-top: auto;
}

.card {
  display: flex;
  flex-direction: column;
}
</style>
</head>
<body>
  <?php include dirname(__DIR__) . '/blog-header.html'; ?>
  <section class="hero">
    <h1>Elite Listen Blog</h1>
    <p>Hearing aid guides, pricing help, and expert hearing care advice.</p>
  </section>

  <main class="blog-container">
    <div class="grid">
      <a class="card latest" href="/blogs/hearing-aid-price-gurgaon.php">
        <span class="eyebrow">Latest Blog Post</span>
        <h2>Hearing Aid Price in Gurgaon (2026)</h2>
        <p>Get the newest price guide first. This post breaks down BTE, RIC, CIC, and IIC hearing aid pricing in Gurgaon and explains what changes the final cost.</p>
        <span class="read-more">Read Latest Post</span>
      </a>

      <a class="card" href="/blogs/best-hearing-aids.php">
        <h2>Best Hearing Aids in Gurgaon (2026 Guide)</h2>
        <p>Compare popular hearing aid types, key features, and top brands with guidance from our clinic.</p>
        <span class="read-more">Read Article</span>
      </a>
    </div>
  </main>
</body>
</html>

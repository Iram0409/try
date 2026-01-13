function loadExample(topic) {
  const desc = document.getElementById("description");
  const video = document.getElementById("video");
  const codeArea = document.getElementById("code");
	const summary = document.getElementById("summary");


  if (topic === "basic") {
    desc.innerHTML = `
      <h3>HTML Basic Structure</h3>
      <p>
        HTML is the standard language used to create web pages.
        Every HTML document starts with a basic structure that includes
        <code>&lt;html&gt;</code>, <code>&lt;body&gt;</code>, and content inside it.
      </p>
    `;

    video.innerHTML = `
      <iframe src="https://youtu.be/it1rTvBcfRg?si=oUVfcQZlcwJ7ORYO"
              allowfullscreen></iframe>
    `;
	  summary.innerHTML = `
  <h4>Summary</h4>
  <ul>
    <li>HTML is used to create the structure of a web page.</li>
    <li>Every HTML document starts with <code>&lt;!DOCTYPE html&gt;</code>.</li>
    <li>The <code>&lt;html&gt;</code> tag wraps all content.</li>
    <li>The <code>&lt;body&gt;</code> tag contains visible elements.</li>
  </ul>
`;


    codeArea.value = `
<!DOCTYPE html>
<html>
  <body>
    <h1>My First Web Page</h1>
    <p>This is a simple HTML page.</p>
  </body>
</html>`;
  }

  if (topic === "heading") {
    desc.innerHTML = `
      <h3>HTML Headings</h3>
      <p>
        HTML headings are used to define titles and subtitles.
        There are six levels of headings from <code>&lt;h1&gt;</code>
        (largest) to <code>&lt;h6&gt;</code> (smallest).
      </p>
    `;

    video.innerHTML = `
      <iframe src="https://www.youtube.com/embed/pQN-pnXPaVg"
              allowfullscreen></iframe>
    `;
summary.innerHTML = `
  <h4>Summary</h4>
  <ul>
    <li>HTML headings define titles and subtitles.</li>
    <li>There are 6 heading levels: <code>&lt;h1&gt;</code> to <code>&lt;h6&gt;</code>.</li>
    <li><code>&lt;h1&gt;</code> is the largest and most important heading.</li>
    <li>Headings improve readability and page structure.</li>
  </ul>
`;

    codeArea.value = `
<!DOCTYPE html>
<html>
  <body>
    <h1>Main Heading</h1>
    <h2>Sub Heading</h2>
    <h3>Small Heading</h3>
  </body>
</html>`;
  }

  if (topic === "paragraph") {
    desc.innerHTML = `
      <h3>HTML Paragraphs</h3>
      <p>
        The <code>&lt;p&gt;</code> tag is used to define paragraphs.
        Browsers automatically add spacing before and after paragraphs.
      </p>
    `;

    video.innerHTML = `
      <iframe src="https://www.youtube.com/embed/HD13eq_Pmp8"
              allowfullscreen></iframe>
    `;
	  summary.innerHTML = `
  <h4>Summary</h4>
  <ul>
    <li>The <code>&lt;p&gt;</code> tag is used to display text paragraphs.</li>
    <li>Browsers automatically add spacing between paragraphs.</li>
    <li>Paragraphs help organize written content.</li>
  </ul>
`;


    codeArea.value = `
<!DOCTYPE html>
<html>
  <body>
    <p>This is a paragraph.</p>
    <p>This is another paragraph.</p>
  </body>
</html>`;
  }

  if (topic === "link") {
    desc.innerHTML = `
      <h3>HTML Links</h3>
      <p>
        HTML links are created using the <code>&lt;a&gt;</code> tag.
        The <code>href</code> attribute specifies the destination URL.
      </p>
    `;

    video.innerHTML = `
      <iframe src="https://www.youtube.com/embed/jEgzxUFN5_c"
              allowfullscreen></iframe>
    `;
	  summary.innerHTML = `
  <h4>Summary</h4>
  <ul>
    <li>Links are created using the <code>&lt;a&gt;</code> tag.</li>
    <li>The <code>href</code> attribute specifies the destination URL.</li>
    <li>The <code>target="_blank"</code> attribute opens links in a new tab.</li>
    <li>Links allow navigation between web pages.</li>
  </ul>
`;


    codeArea.value = `
<!DOCTYPE html>
<html>
  <body>
    <a href="https://www.google.com" target="_blank">
      Visit Google
    </a>
  </body>
</html>`;
  }

  if (topic === "image") {
    desc.innerHTML = `
      <h3>HTML Images</h3>
      <p>
        Images are added using the <code>&lt;img&gt;</code> tag.
        The <code>src</code> attribute defines the image path,
        while <code>alt</code> provides alternative text.
      </p>
    `;

    video.innerHTML = `
      <iframe src="https://www.youtube.com/embed/6nJZs8v6JrE"
              allowfullscreen></iframe>
    `;
summary.innerHTML = `
  <h4>Summary</h4>
  <ul>
    <li>Images are added using the <code>&lt;img&gt;</code> tag.</li>
    <li>The <code>src</code> attribute defines the image location.</li>
    <li>The <code>alt</code> attribute provides alternative text.</li>
    <li>Alt text improves accessibility and SEO.</li>
  </ul>
`;

    codeArea.value = `
<!DOCTYPE html>
<html>
  <body>
    <h2>Sample Image</h2>
    <img src="https://via.placeholder.com/200" alt="Sample Image">
  </body>
</html>`;
  }

  document.getElementById("output").srcdoc = "";
}

function runCode() {
  document.getElementById("output").srcdoc =
    document.getElementById("code").value;
}

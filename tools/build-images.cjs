// Turns the generated photographs in photos-in/ into the theme's images (run: node tools/build-images.cjs).
// photos-in/rowA.jpg and rowB.jpg are two AI-generated rows of four bottles; each bottle is cropped to its own product photo.
const path = require('path');
const sharp = require(path.join('..', '..', 'engineering-consultancy', 'node_modules', 'sharp'));
const out = path.join(__dirname, '..', 'theme', 'abaq', 'assets', 'img');
const inn = (f) => path.join(__dirname, '..', 'photos-in', f);
const widths = { 'rowA.jpg': 0.43, 'rowB.jpg': 0.36 };
const rows = {
  'rowA.jpg': { dawn: 0.167, jasmine: 0.386, oud: 0.606, amber: 0.825 },
  'rowB.jpg': { sandal: 0.192, sidr: 0.392, citrus: 0.595, sea: 0.797 },
};
(async () => {
  for (const [file, bottles] of Object.entries(rows)) {
    const { width: W, height: H } = await sharp(inn(file)).metadata();
    // A narrow crop keeps the neighbours out; the plain background is then extended on both sides to 4:5.
    const h = Math.round(H * 0.72), w = Math.round(H * widths[file]), top = Math.round(H * 0.15);
    for (const [slug, cx] of Object.entries(bottles)) {
      const left = Math.max(0, Math.min(W - w, Math.round(W * cx - w / 2)));
      const narrow = await sharp(inn(file)).extract({ left, top, width: w, height: h }).resize({ height: 800 }).toBuffer();
      const { width: nw } = await sharp(narrow).metadata();
      const pad = Math.floor((640 - nw) / 2);
      await sharp(narrow).extend({ left: pad, right: 640 - nw - pad, extendWith: 'copy' }).jpeg({ quality: 80, mozjpeg: true }).toFile(path.join(out, `p-${slug}.jpg`));
    }
  }
  await sharp(inn('perfume-hero.jpg')).jpeg({ quality: 80, mozjpeg: true }).toFile(path.join(out, 'story.jpg'));
  await sharp(inn('perfume-collection.jpg')).resize({ width: 1600 }).jpeg({ quality: 78, mozjpeg: true }).toFile(path.join(out, 'collection.jpg'));
  await sharp(inn('perfume-oud.jpg')).resize({ width: 900 }).jpeg({ quality: 78, mozjpeg: true }).toFile(path.join(out, 'oud.jpg'));
  console.log('images ready');
})();

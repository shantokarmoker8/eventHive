const tl = gsap.timeline();
tl.from("h2", {
  y: -10,
  opacity: 0,
  duration: 0.5,
  delay: 0.5,
});
tl.from("h4", {
  y: -5,
  opacity: 0,
  duration: 1,

  stagger: 0.3,
});

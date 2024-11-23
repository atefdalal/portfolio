window.onload = function() {
  VANTA.NET({
    el: "#vanta-bg",              
    mouseControls: true,
    touchControls: true,
    gyroControls: false,
    minHeight: 200.0,
    minWidth: 200.0,
    scale: 1.0,
    scaleMobile: 1.0,
    
    color: 0x85C1D8,               // Bleu pastel 
    backgroundColor: 0xFFFFFF,     // Blanc cassé 
    color2: 0xA9D0F5,              // Bleu clair
    
    points: 8.0,                  // Moins de points
    maxDistance: 12.0,            // Plus de distance entre les points
    spacing: 30.0,                // Espacement

    showDots: true,             
  });
};

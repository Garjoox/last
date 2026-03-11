<?php
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Premium About Page Design Showcase</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' rel='stylesheet'>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .showcase-container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 60px;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.2);
        }
        
        .showcase-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .showcase-title {
            font-size: 48px;
            font-weight: 700;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .showcase-subtitle {
            font-size: 20px;
            color: #6c757d;
            margin-bottom: 40px;
        }
        
        .design-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .feature-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .feature-icon i {
            font-size: 24px;
            color: #ffffff;
        }
        
        .feature-title {
            font-size: 20px;
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 12px;
        }
        
        .feature-description {
            font-size: 16px;
            color: #6c757d;
            line-height: 1.6;
        }
        
        .measurements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 60px;
        }
        
        .measurement-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border-left: 4px solid #2a5298;
        }
        
        .measurement-value {
            font-size: 24px;
            font-weight: 700;
            color: #1e3c72;
            margin-bottom: 8px;
        }
        
        .measurement-label {
            font-size: 14px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .preview-section {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 40px;
            margin-bottom: 40px;
        }
        
        .preview-title {
            font-size: 32px;
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .preview-image {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-premium {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 32px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(30, 60, 114, 0.3);
            color: #ffffff;
        }
        
        .btn-outline-premium {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 32px;
            background: transparent;
            color: #1e3c72;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid #1e3c72;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-premium:hover {
            background: #1e3c72;
            color: #ffffff;
            transform: translateY(-2px);
        }
        
        .tech-specs {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            margin-top: 40px;
        }
        
        .tech-title {
            font-size: 28px;
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .tech-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .tech-item {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .tech-item h4 {
            color: #1e3c72;
            margin-bottom: 12px;
            font-size: 18px;
        }
        
        .tech-item ul {
            list-style: none;
            padding: 0;
        }
        
        .tech-item li {
            padding: 6px 0;
            color: #6c757d;
            position: relative;
            padding-left: 20px;
        }
        
        .tech-item li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #2a5298;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class='showcase-container'>
        <div class='showcase-header'>
            <h1 class='showcase-title'>Premium About Page Design</h1>
            <p class='showcase-subtitle'>Perfectly measured, professionally structured, and meticulously crafted</p>
        </div>
        
        <div class='design-features'>
            <div class='feature-card'>
                <div class='feature-icon'>
                    <i class='fas fa-ruler-combined'></i>
                </div>
                <h3 class='feature-title'>Perfect Measurements</h3>
                <p class='feature-description'>Every element is precisely measured with pixel-perfect spacing, margins, and proportions for optimal visual balance.</p>
            </div>
            
            <div class='feature-card'>
                <div class='feature-icon'>
                    <i class='fas fa-layer-group'></i>
                </div>
                <h3 class='feature-title'>Professional Structure</h3>
                <p class='feature-description'>Modular layout with clear visual hierarchy, consistent spacing patterns, and organized content sections.</p>
            </div>
            
            <div class='feature-card'>
                <div class='feature-icon'>
                    <i class='fas fa-palette'></i>
                </div>
                <h3 class='feature-title'>Premium Design</h3>
                <p class='feature-description'>Modern gradient backgrounds, sophisticated animations, and elegant visual effects for professional appeal.</p>
            </div>
            
            <div class='feature-card'>
                <div class='feature-icon'>
                    <i class='fas fa-mobile-alt'></i>
                </div>
                <h3 class='feature-title'>Responsive Layout</h3>
                <p class='feature-description'>Flawlessly adapts to all screen sizes with breakpoints at 992px, 768px, and mobile-optimized layouts.</p>
            </div>
            
            <div class='feature-card'>
                <div class='feature-icon'>
                    <i class='fas fa-magic'></i>
                </div>
                <h3 class='feature-title'>Advanced Animations</h3>
                <p class='feature-description'>Smooth hover effects, floating elements, pulse animations, and micro-interactions throughout.</p>
            </div>
            
            <div class='feature-card'>
                <div class='feature-icon'>
                    <i class='fas fa-database'></i>
                </div>
                <h3 class='feature-title'>Dynamic Content</h3>
                <p class='feature-description'>Fully integrated with database for dynamic skills, profile information, and content management.</p>
            </div>
        </div>
        
        <div class='measurements-grid'>
            <div class='measurement-item'>
                <div class='measurement-value'>120px</div>
                <div class='measurement-label'>Section Padding</div>
            </div>
            <div class='measurement-item'>
                <div class='measurement-value'>56px</div>
                <div class='measurement-label'>Hero Title</div>
            </div>
            <div class='measurement-item'>
                <div class='measurement-value'>400px</div>
                <div class='measurement-label'>Profile Frame</div>
            </div>
            <div class='measurement-item'>
                <div class='measurement-value'>32px</div>
                <div class='measurement-label'>Card Padding</div>
            </div>
            <div class='measurement-item'>
                <div class='measurement-value'>24px</div>
                <div class='measurement-label'>Border Radius</div>
            </div>
            <div class='measurement-item'>
                <div class='measurement-value'>80px</div>
                <div class='measurement-label'>Icon Size</div>
            </div>
            <div class='measurement-item'>
                <div class='measurement-value'>8px</div>
                <div class='measurement-label'>Progress Height</div>
            </div>
            <div class='measurement-item'>
                <div class='measurement-value'>20px</div>
                <div class='measurement-label'>Timeline Gap</div>
            </div>
        </div>
        
        <div class='preview-section'>
            <h2 class='preview-title'>Design Preview</h2>
            <div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;'>
                <div>
                    <h4 style='color: #1e3c72; margin-bottom: 15px; text-align: center;'>Hero Section</h4>
                    <div style='background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); height: 200px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;'>
                        Full-height hero with perfect measurements
                    </div>
                </div>
                <div>
                    <h4 style='color: #1e3c72; margin-bottom: 15px; text-align: center;'>Expertise Cards</h4>
                    <div style='background: #ffffff; border: 1px solid #e9ecef; height: 200px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);'>
                        Grid layout with 32px gaps
                    </div>
                </div>
                <div>
                    <h4 style='color: #1e3c72; margin-bottom: 15px; text-align: center;'>Values Section</h4>
                    <div style='background: #f8f9fa; height: 200px; border-radius: 12px; display: flex; align-items: center; justify-content: center;'>
                        4-column responsive grid
                    </div>
                </div>
            </div>
        </div>
        
        <div class='tech-specs'>
            <h3 class='tech-title'>Technical Specifications</h3>
            <div class='tech-grid'>
                <div class='tech-item'>
                    <h4>📐 Layout Structure</h4>
                    <ul>
                        <li>CSS Grid for main layouts</li>
                        <li>Flexbox for component alignment</li>
                        <li>Container max-width: 1200px</li>
                        <li>Consistent 32px grid gaps</li>
                        <li>Perfect centering techniques</li>
                    </ul>
                </div>
                
                <div class='tech-item'>
                    <h4>🎨 Visual Design</h4>
                    <ul>
                        <li>Custom gradient backgrounds</li>
                        <li>Backdrop blur effects</li>
                        <li>Precise shadow layers</li>
                        <li>Consistent border radius (20px)</li>
                        <li>Professional color palette</li>
                    </ul>
                </div>
                
                <div class='tech-item'>
                    <h4>⚡ Performance</h4>
                    <ul>
                        <li>Optimized animations</li>
                        <li>Efficient CSS selectors</li>
                        <li>Minimal reflows</li>
                        <li>Hardware acceleration</li>
                        <li>Smooth 60fps transitions</li>
                    </ul>
                </div>
                
                <div class='tech-item'>
                    <h4>📱 Responsive Breakpoints</h4>
                    <ul>
                        <li>Desktop: >992px</li>
                        <li>Tablet: 768px-992px</li>
                        <li>Mobile: <768px</li>
                        <li>Fluid typography scaling</li>
                        <li>Touch-optimized interactions</li>
                    </ul>
                </div>
                
                <div class='tech-item'>
                    <h4>🔧 Code Quality</h4>
                    <ul>
                        <li>Semantic HTML5 structure</li>
                        <li>BEM CSS methodology</li>
                        <li>Accessible markup</li>
                        <li>Cross-browser compatible</li>
                        <li>SEO optimized</li>
                    </ul>
                </div>
                
                <div class='tech-item'>
                    <h4>🎯 User Experience</h4>
                    <ul>
                        <li>Intuitive navigation</li>
                        <li>Clear visual hierarchy</li>
                        <li>Engaging micro-interactions</li>
                        <li>Fast loading performance</li>
                        <li>Professional presentation</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class='action-buttons'>
            <a href='about.php' class='btn-premium' target='_blank'>
                <i class='fas fa-eye'></i>
                <span>View Premium Design</span>
            </a>
            <a href='index.php' class='btn-outline-premium' target='_blank'>
                <i class='fas fa-home'></i>
                <span>Back to Home</span>
            </a>
            <a href='contact.php' class='btn-outline-premium' target='_blank'>
                <i class='fas fa-envelope'></i>
                <span>Contact Page</span>
            </a>
        </div>
    </div>
</body>
</html>";
?>

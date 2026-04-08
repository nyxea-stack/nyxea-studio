// stl_viewer.js
import * as THREE from 'https://unpkg.com/three@0.158.0/build/three.module.js';
import { STLLoader } from 'https://unpkg.com/three@0.158.0/examples/jsm/loaders/STLLoader.js';
import { OrbitControls } from 'https://unpkg.com/three@0.158.0/examples/jsm/controls/OrbitControls.js';

export function initStlViewer(containerId, stlUrl, colorHex = '#6366f1') {
    const container = document.getElementById(containerId);
    if (!container) return;

    // Dimensions
    const width = container.clientWidth;
    const height = container.clientHeight || 400;

    // Scene
    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#0f172a'); // Nyxea dark background

    // Camera
    const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);
    camera.position.set(200, 200, 200);

    // Renderer
    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(width, height);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);

    // Lighting
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
    scene.add(ambientLight);

    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(1, 1, 1).normalize();
    scene.add(directionalLight);
    
    const backLight = new THREE.DirectionalLight(0xffffff, 0.3);
    backLight.position.set(-1, -1, -1).normalize();
    scene.add(backLight);

    // Controls
    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;

    // Add a subtle grid
    const gridHelper = new THREE.GridHelper(400, 40, 0x444444, 0x222222);
    gridHelper.position.y = -50;
    scene.add(gridHelper);

    // Load STL
    const loader = new STLLoader();
    
    // Show a loading text
    const loadingEl = document.createElement('div');
    loadingEl.innerText = "Chargement du modèle 3D...";
    loadingEl.style.position = "absolute";
    loadingEl.style.top = "50%";
    loadingEl.style.left = "50%";
    loadingEl.style.transform = "translate(-50%, -50%)";
    loadingEl.style.color = "#fff";
    loadingEl.style.fontFamily = "Inter, sans-serif";
    container.style.position = "relative";
    container.appendChild(loadingEl);

    loader.load(
        stlUrl,
        function (geometry) {
            loadingEl.remove();

            const material = new THREE.MeshPhongMaterial({ 
                color: new THREE.Color(colorHex), 
                specular: 0x111111, 
                shininess: 100 
            });
            const mesh = new THREE.Mesh(geometry, material);

            // Center geometry
            geometry.computeBoundingBox();
            const center = new THREE.Vector3();
            geometry.boundingBox.getCenter(center);
            mesh.position.sub(center); // Center the mesh
            
            // Adjust camera to fit object
            const size = new THREE.Vector3();
            geometry.boundingBox.getSize(size);
            const maxDim = Math.max(size.x, size.y, size.z);
            camera.position.set(maxDim * 1.5, maxDim * 1.5, maxDim * 1.5);
            camera.lookAt(0, 0, 0);

            // Add mesh to a pivot group
            const pivot = new THREE.Group();
            pivot.add(mesh);
            scene.add(pivot);
            
            // Auto-rotate flag
            let autoRotate = true;
            controls.addEventListener('start', () => autoRotate = false);

            function animate() {
                requestAnimationFrame(animate);
                controls.update();
                
                if(autoRotate) {
                    pivot.rotation.y += 0.005;
                }
                
                renderer.render(scene, camera);
            }
            animate();
        },
        (xhr) => {
            if (xhr.lengthComputable) {
                const percentComplete = xhr.loaded / xhr.total * 100;
                loadingEl.innerText = "Chargement... " + Math.round(percentComplete, 2) + "%";
            }
        },
        (error) => {
            console.error(error);
            loadingEl.innerText = "Erreur de chargement ou format non supporté par le visualiseur (STL requis).";
            loadingEl.style.color = "#f43f5e";
        }
    );

    // Responsive
    window.addEventListener('resize', () => {
        if (!container) return;
        const width = container.clientWidth;
        const height = container.clientHeight || 400;
        renderer.setSize(width, height);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    });
}

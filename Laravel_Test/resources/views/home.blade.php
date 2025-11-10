@extends('layouts.app')

@push('styles')
<style>
/* ===== HERO SECTION ===== */
.hero {
    background: linear-gradient(135deg, #ffe6e6 0%, #ffffff 50%, #ffecec 100%);
    border-radius: 18px;
    padding: 50px 32px;
    box-shadow: 0 10px 30px rgba(0,0,0,.08);
    overflow: hidden;
    position: relative;
    animation: fadeIn 1s ease;
}

/* animated glow circles */
.hero::before,
.hero::after {
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;
    background:rgba(255,0,0,0.12);
    filter:blur(80px);
    animation: float 6s infinite alternate ease-in-out;
}
.hero::before { top:-30px; left:-30px; }
.hero::after { bottom:-20px; right:-20px; animation-delay:2s; }

@keyframes float {
    0% { transform: translateY(0); }
    100% { transform: translateY(15px); }
}

.hero h1 {
    color:#b30000;
    font-weight:800;
    letter-spacing:.4px;
    text-shadow:0 1px 2px rgba(0,0,0,.05);
}
.hero p.lead { color:#444; }

/* animated pill badge */
.badge-pill {
    display:inline-block;
    background: linear-gradient(90deg, #ff4d4d, #b30000);
    color:#fff;
    border-radius:40px;
    padding:10px 18px;
    font-size:13px;
    font-weight:600;
    background-size:200% auto;
    animation: colorSlide 3s linear infinite;
}

.badge-pill i { animation: pulse 1.6s infinite; }

@keyframes pulse {
    0% { transform:scale(1); opacity:1; }
    50% { transform:scale(1.25); opacity:0.65; }
    100% { transform:scale(1); opacity:1; }
}

@keyframes colorSlide {
    0% { background-position:0% 50%; }
    50% { background-position:100% 50%; }
    100% { background-position:0% 50%; }
}

/* ===== GLOBAL UI ===== */
.section-title {
    font-weight:800;
    color:#b30000;
    border-left:5px solid #b30000;
    padding-left:10px;
    margin-bottom:15px;
}

.feature-card, .module-card, .step-card {
    background:#fff;
    border:0;
    border-radius:14px;
    box-shadow:0 4px 12px rgba(0,0,0,.07);
    transition: .2s;
}
.feature-card:hover, .module-card:hover, .step-card:hover {
    transform: translateY(-4px);
}

/* icons bubble */
.feature-icon, .module-icon, .step-icon {
    width:52px; height:52px;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    background:#ffe1e1; color:#b30000;
}

/* ===== BLOOD GROUP GRID ===== */
#blood-groups img { transition:.2s; }
#blood-groups img:hover { transform:scale(1.2); }

#blood-groups .rounded {
    transition:.2s;
}
#blood-groups .rounded:hover {
    background:#fff4f4;
    box-shadow:0 8px 18px rgba(179,0,0,.18);
}

/* ===== STATS ===== */
.stat-box {
    background:#b30000;
    color:#fff;
    border-radius:14px;
    padding:24px;
    box-shadow:0 8px 20px rgba(179,0,0,.25);
    text-align:center;
}

/* ===== CTA SECTION ===== */
.cta {
    background: linear-gradient(135deg, #b30000 0%, #d22 100%);
    color:#fff;
    border-radius:14px;
    padding:32px;
    text-align:center;
    animation: fadeIn .8s ease;
}
.cta .btn { border-radius:10px; }

/* ===== ANIMATIONS ===== */
@keyframes fadeIn {
    from { opacity:0; transform:translateY(10px); }
    to { opacity:1; transform:translateY(0); }
}

/* ===== LINK HOVER ===== */
.link-soft { color:#b30000; text-decoration:none; }
.link-soft:hover { text-decoration:underline; }

/* ===== SMALL DEVICE FIX ===== */
@media (max-width: 768px) {
    .hero { padding:30px 20px; }
    .hero img { width:100px; }
}

</style>
@endpush

@section('content')
<div class="container">

    {{-- Hero --}}
    <div class="hero mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="pe-lg-4">
                <span class="badge-pill mb-2"><i class="fa-solid fa-droplet me-2"></i>Hospital Management & Online Blood Donation System</span>
                <h1 class="mb-2">Donate Blood In Hospital & Save Lives.</h1>
                <p class="lead mb-3">
                    A centralized web platform connecting donors, recipients, and blood banks with real-time inventory and fast emergency request handling.
                </p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="#about" class="btn btn-danger"><i class="fa-solid fa-circle-info me-2"></i>About Project</a>
                    <a href="#modules" class="btn btn-outline-danger"><i class="fa-solid fa-diagram-project me-2"></i>View Modules</a>
                    <a href="#" class="btn btn-outline-secondary"><i class="fa-solid fa-book me-2"></i>Documentation</a>
                </div>
            </div>
            <div class="text-center mt-4 mt-lg-0">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhg44N2uoRgxtylZR11ITHD1xWVpPeNpI8Hw&s" width="140" alt="blood">
                <div class="small text-muted mt-2">Trusted. Secure. Fast.</div>
            </div>
        </div>
    </div>

    {{-- About Project --}}
    <div id="about" class="mb-5">
        <h3 class="section-title mb-3">About the Project</h3>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="feature-card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="feature-icon me-2"><i class="fa-solid fa-shield-heart"></i></div>
                        <h6 class="mb-0">Purpose</h6>
                    </div>
                    <p class="mb-0 text-muted">
                        Reduce emergency delays by enabling fast donor discovery, verified information, and real-time blood unit visibility across banks.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="feature-icon me-2"><i class="fa-solid fa-lock"></i></div>
                        <h6 class="mb-0">Security</h6>
                    </div>
                    <p class="mb-0 text-muted">
                        Role-based access, hashed passwords, validated inputs, and safe database queries to protect all users and records.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="feature-icon me-2"><i class="fa-solid fa-laptop-code"></i></div>
                        <h6 class="mb-0">Stack</h6>
                    </div>
                    <p class="mb-0 text-muted">
                        PHP, MySQL, Blade, Bootstrap, and JavaScript with clean MVC structure and scalable database schema.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Available Blood Groups --}}
<div id="blood-groups" class="mb-5">
    <h3 class="section-title mb-3">Available Blood Groups</h3>

    <div class="row g-3 text-center">

        @php
            $groups = [
                ['name' => 'A+', 'img' => 'data:image/jpeg;base64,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'],
                ['name' => 'A-', 'img' => 'data:image/jpeg;base64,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'],
                ['name' => 'B+', 'img' => 'data:image/jpeg;base64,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'],
                ['name' => 'B-', 'img' => 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxATEBUQEBEREA8QFhEQEBAQFRAVEBARFRkWFxURFRgYHSkhGBolGxcVITEhJiktLi4xFx8zODMtNygtLisBCgoKDg0OGxAQGy0lICYtKy0yLS0tLS0vLy8vLS0tLy0tLy0tLS0uMistKy0tLi0yLS0tLS0tLTAtLS0tLS0tLf/AABEIAP8AxgMBEQACEQEDEQH/xAAcAAEAAQUBAQAAAAAAAAAAAAAABwIDBAUGAQj/xABIEAABAwIBBwgFBg0EAwAAAAABAAIDBBEFBhIhMUFRYQcTFCIycYGRQlKhsdEjYoKSssEVMzRDU1RjcnOTosLSFiSD4TWz4v/EABsBAQACAwEBAAAAAAAAAAAAAAACBQEDBAYH/8QAQBEAAgECAgULAwEFBwUBAAAAAAECAwQREgUTITFBBhQiUWFxgZGhscEy0eHwM0JSU3IVIzRigpLxJDWissIW/9oADAMBAAIRAxEAPwCcUAQBAEAQBAEAQBAEAQFMjw0FxNg0Ek7gNZR7DMU5PBGiyIxrpdIJSeuHyMeNos4loP0S1aLeprIYlnpey5pcumt2Ca8tvqmb9byrCAIAgCAIAgCAIAgCAIAgCAIAgCAIAgCAIAgCA5nlGxTmMPlsbPm+QZ3vvnf0hxXPdTyU327C40Da84vYY7o9J+G71wOM5G8UzZpaVx0StErN2ezQ4d5aR9VcljPCTieh5VWualCuuDwfc93r7ksqzPDBAEAQBAEAQBAEAQBAEAQBAEAQBAEAQBAEAQBAQ3yt4zztU2mabsph1rbZX2Lu+wzRw6yqb2pmnlXA+gcmLPVW7rSW2fsvu8fQ5LAsSdT1MVQ3XE8OIG1upzfFpI8VzU55JKReXlsrmhOi+K9eHkz6Ohla9rXtIc14Dmkai0i4I8FfJ4rFHyWcHCTjLethWskQgCAIAgCAIAgCAIAgCAIAgCAIAgCAIAgCA1uUWLNpaaSodpzG9VvrPOhrfE2WurUVODkzrsLSV1cRox4vb2Liz51qJnPe57znPeXPc46y5xuT5qhbbeLPrEIRhFRisEtiKEJk0clGNc9Scw43kpSG6dZidcsPh1m/RG9W1lUzQyvgfPOUtlqbnWx3T2+K3/D8Wduuw84EAQBAEAQBAEAQBAEAQBAEAQBAEAQBAEAQEPcrOP8AOzikjN46fTJbU6Y7PojR3kqqvauaWRcD33Jmw1VF3E1tlu/p/P2OBXEeoCA3+Q2N9ErWSE2if8lNuzHEdbwNj4Ldb1dXNPgVemLHndrKC+pbV3r77ifwVeHy09QBAEAQBAEAQBAEAQBAEAQBAEAQBAEAQGjyyx4UdI+XRzrupC07ZDqNtw0k9y016urhiWWirB3tyqf7u99353Hz9JIXEucS5ziXOJ0kk6SSqNvE+pRiopJbkUoSCAICbuTHH+kUgiebzU1mOvrdH6DvIW+jxVvaVc8MHvR845Q2HNrnWRXRnt8eK+fE7FdZQBAEAQBAEAQBAEAQBAEAQBAEAQBAEAJQED8oWUXS6o5hvTwXjh3O9aT6RA8AFS3NbWT2bkfTNB6O5nb9JdOW1/C8PfE5hc5dBAEAQG5yRxx1HVMnF8zsStHpRu7XiNBHEBbaFXVzUiv0nYq8t5UuO9d/62H0HBK17WvYQ5jwHNcNIc0i4I4WV4mmsUfK5wlCTjJYNbGVrJEIAgCAIAgCAIAgCAIAgCAIAgCAIDh+VHKPo9P0aN1p6gEG2tkOpx8dQ8dy47ytkjlW9npOTmjecVtdNdGPq+Hlv8iGFUn0IIAgCAIAgJY5Jco89hoZT14wXwE+lH6TPA6RwJ3Kzsq2KyPwPDcptHZJ86gtj2S7+D8ffvJHXeeSCAIAgCAIAgCAIAgCAIAgCAIAgMbEq6OCF88pzY42lzj7gN5JsAOKjOSinJm63oTr1I0oLFt4HzzjmKyVVQ+ok1vOht7hjRoawcAFRVajnJyZ9Vs7WFpRjRhw9Xxfia8rWdQWTIQBAEAQGRh9bJDKyaI5skbg5p4jYd4OrxWYycXijTXowr05U5rFNYH0Lk9jEdXTsqI9TxZzdrHjtMPcfuKvaVRVIqSPlV9ZztK8qU+HquDNkthyBAEAQBAEAQBAEAQBAEAQBAEBE3KzlFzkgoYj1IiHTkelJsZxDQb954Krva2LyLhvPc8mdHauDuqi2vYu7r8fbvOAzFXnqcSy7Wsk0eLJkIAgCAIAgOx5Ncpei1HNSOtT1BDXX1Ryamv4DYfA7F1WlbJLB7mef5QaN51Q1kF04+q4r5X5JuVwfOQgCAIAgCAIAgCAIAgCAIAgNHljjwo6R82jnD1IWnbIdRtuGknuWmvV1cMSy0VYO9uVT4b33fncQOwOcTI8lznkuJOskm5J7yqGTxZ9MeEUoR3ISCwJWDMdrMRTN4QBAEAQBAEAQE1cmOUvSafmJXXqKcAXJ0yRamv4kaj4Hare0rZ45XvR865Q6N5tW1sF0Jej4r5Xj1HarrPPBAEAQBAEAQBAEAQBAEAQEIZeY302sLWG9NT3Yy2px9OTxIsOACpbutnns3I+j6FsuZWuaS6ctr+F4e5pSxchYZjFrdAA3rKN9LazDUjoCAIAgCAIAgCA2GAYtJS1DKiPWw9Zux7D2mHvH3KdOo6clJHJe2kLqhKjPj6Pgz6Gw6tZPEyaI50cjQ5p4HYeI1eCvYyUkmj5VXoToVJU5rangZKkaQgCAIAgCAIAgCAIAgOS5Ssf6NRljDaeovFHbW1vpvHcDa+9wXLd1ckMFvZe6AsOdXKlJdGG19/BfrgmRNRU2awX1nSfgqY9xVqZpF1zFggpGrrAXPs0E5ujQLrKR20sIxxZWzB6o6qec90ch+5T1c+pkXeW631I+aKvwJV/qtR/Kl+Czqp9T8jHPrb+ZH/cvuY9RRyx/jI5I/32ub7wouLW9G2FanU+iSfc0ywsG0IAgCAIAgJH5I8oc15oZD1ZLvgvsfbrM4AgX7wd677Ktg8j8DyPKfR+aCuoLatku7g/Dd3dxLCszw4QBAEAQBAEAQBAEAQEGZU4p07EXOBvBD1I9xYw9r6TtPcRuVJcVdZNvgfSdHWvMbFJ/VLa+9/Zep45i0GVItPbtWCaeJOdNCxrRmNa0WGhoAHsXoopJbD5tUnKUnmeJeWTWEB45oOggEbihlNrcc1j2Q1DUg/JiCU6RLCA03+c3U738Vz1LWnPhgW9lpy7tn9WaPVLb5PeiHMpcn5qKbmphcHrRyN7Ejd43HeNnkTU1aUqcsGe/wBH6QpXtLWU/FcU/wBbmalazvCAIAgLlPM5j2yMJa9ha9jhra5puCPFE2niiE4RnFwksU1gz6HyaxhtXSx1DdBeLPaPRkGhzfP2WV9SqKpBSPlGkLOVpcSovhu7VwNothxhAEAQBAEAQBAEBzHKJjPRqF5abSzfIx21guBzneDb+Nlz3VTJTfW9hc6Csuc3cU/pj0n4bvNkV5PUtoy863nR+6NHvuqZI9rfVcamXqNi6NZwORSMDFTmxOO8Zvno+KidVt0qiRO8XZHcF6FHzOW9mDlBVuipJ5mWz4opJG3FxnNaSLhRqycYNrqOmypRrXNOnLc5JPxZD45ScSvfnI+7m2WVVzyr1nvf/wA3YYfS/NnR5LcprnythrWMaHkNbNHcBpOgZ7STovtFrblvo3rbwn5lTpHkzGFN1LZt4fuv4fxx6yTVYnjjl+UfCmz4fKSBnwAzsdtGZpcPFt/ZuXNdQUqb7Npc6BupUL2C4S6L8d3kyCFTH00IAgCAICQ+R/Gcyd9I49WYc5GNglaOsB3t+wF3WNTCTg+J5TlTZZ6UbiK2x2Puf2fuS4rQ8IEAQBAEAQBAEAQEN8rGJGatbTNN2wANt+1ksT7Mweaqb2eaeXqPoHJm2VG0daW+XsvziXoaUMY1g1NAb5LRga5Vc8nJ8Tx0axgFI0GVDrNY3eS7yFvvUZFpo5YylInyLsjuCv0fMJb2arK78gqv4E32Ctdf9nLuZ26L/wAZS/qj7nzuqI+sABDB9M0YcI2B3aDW53fYXXoY7lifHqrTnLLuxZhZTzNZRVDnahDLo33aQB4khQrPCm32HRo6DndU4x/iXufOaoT60EAQBAEBlYXWugnjnZ2onteONjpHiNHipQk4yUkaLmhGvSlSluaaPpGmna9jZGm7Xta9p3hwuCr9PFYo+R1IOnNwlvTwLiyQCAIAgCAIAgKZHhoLjoDQSTuA1o9hmKcngiAMMearEDM4dt8k7gdNtJIHgSAqHHPPE+o3CVrZKnHglH4O0fEtuB55SLLolHA2KRyGV5+VY3cy/mT8FqnvL7Ra/u2+0+gIuyO4K/R8tlvZgZR0z5KOeKMZ0kkUrGNuBdzmkAXOgaVCqnKDS6jqsKkaVzTnN4JSTfdiQ6zk6xMn8S0cTJFb2FVXM6vUe/lyisF++/J/Y6/JDk3EMjZ6t7ZHsIdHEy5Y1w1OcT2rbrea6qFnleaZQaU5Sa+DpW6aT3t78OpdRIi7zyhFPKllayQdBp3BzQ4Goe3S0lukRA7bGxJ3gcVWXlwn0I+J7fk5omdN86rLB4dFd/H4X/BGy4D14QBAEAQBATtyaV3O4bFc3dFnQnuaeqPqlqubSWakj5nygoaq+nhueD89/ridSukpQgCAIAgCAIDSZbVPN4dUvvb5JzAeMnUHtctNxLClJ9hY6Ipay9pR/wAyflt+CJ+T6nvJK/1WtaPpG/8AaqmisWz3GnKmEIR62/T/AJOzfEt2B59SLL4lHA2KRweWYtUgfMb73LRU3nptEvGh4v4PoCLsjuCvkfLZb2VLJgIAgNRlJgrqqIxComp7gj5ItzXX2PFruHAELVVp6xYY4HfYXqtKmd04y7/jgu/BkJZT5L1FE/NlAdG4nm5mdh/D5ruB9utU9ahKk9p9F0dpShfQxpvBrenvX3XaaRaiyMgUMx0iKQg6Qcx2n2LOWXUanXpL95eaHQJv0Uv1H/BMkuoxzil/EvNDoE36KX6j/gmSXUOcUv4l5otzQPZ22OZfVnAi/msNNbycakZ/S0+4toTJa5GJr088fqytfb95tv7FZ2D6LXaeF5WQwr059cWvJ/kkVd55MIAgCAIAgCA5blO/8XP/AMP/ALY1zXf7F+HuXXJ7/uFP/V/6s4nk0hvDM7e9o8gfiuC3WxnouUE/72C7H7nWviW9oo1MsPiUGjYpkdZdNtVf8bPe5ctX6j1mhnjb+L+CfIuyO4K9R8wlvZrcqZHNoalzSWubDMWuaSHNIabEEaioVnhTk11HZo2Kld0oyWKco+5AzcoK0G4q6n+dL8VSa2p/E/M+mvR9o99KP+1fY6TJ/lIq4XAVB6TD6WcAJWje123uPsXRSvJxfS2oqL7k3bVot0Vkl6eK+xMdHUsljbLGc6ORoe1w2tOkK2jJSWKPAVaUqU3CawaeDMfGsLjqYHwSi7JBa+1rtjxxB0qNSCnFxZttLqdtWjVhvXr2eJ8619I6KV8L+3E50bu9pto4KhlFxbTPrFGrGrTjUjuaT8z6KwP8lg/hQ/YCvqf0LuPk95/iKn9UvczlM5ggIq5avxlN+7N72Ktv98T23JL6KvfH5I4gjznBu+/s0qvSxPWzllWJJvIoDaq3f7e3f8rf7lY2H73h8njuV2GNH/V/8knqxPGhAEAQBAEAQGjy4pecw6pZrtG6Txjs8fZWm4jjSkiy0PV1d9Sl24eez5OF5KrGGdu0PYfNpH3LgtdqZ6XlJsq032P3OzfCuho88plh8Ki0bVMjDlDbasH8NnvcuKv9R7LQbxtfF/BO8XZHcFdo+Zy3s1WV35BVfwJvsFa6/wCzl3M7dF/4yl/VH3PndUR9YCAnTkwc44ZDnX0GUNv6ue7/ALVzafskfNOUSS0hPDs9kdWukpCAuUMAYnUW1ZzT4ljb+26pLr9rI+oaCbdhSx6n7sQ5c4kxrWNqSGsAa0ZkOhoFgOzuRXVVLBP2E9B2E5OUqe17d8vuV/6+xT9aP8uD/BZ51V6/Yj/YGj/5frL7j/X2KfrR/lwf4Jzqr1+w/sDR/wDL9Zfc1eM47U1RaamUymO4ZdrG2BtfsgbgtVSrOp9TOy0sbe1TVGOGO/a37sowuPRLIdUcT9Pzn9Ro/q9iQW99hK4lthBcZL02/BKHI1Balmkt25c0cQ1rf8irGwXQb7TxnKupjcQh1R92/sSCu48sEAQBAEAQBAUysDmlp0hwLSN4Ogo1iZjJxaa4EQ8njujYjNRSaC7PjBOi74iSPNucfJVNv0Kjgz3mnFzmxp3MOGD8JL4eBJr4V3OJ45TLD4VFo2qZEfKSf98R6scY9hP3quufrPdaAX/SJ9bZOkXZHcFdI+ay3s1eVjSaCpABJMEwAGsnNK11v2cu5nboxpXlJv8Aij7nzw2NxOaAS7VmgG991lRYH1ZySWLew6PJ7IisqXi8boYb9aWVpaAPmg6XHu0cV0Urac3uwRU32m7W1i+kpS6k8fPqJxw2hZBCyGMWjiaGNG2w2nidauIRUUoo+b3FederKrPe3iXKqoZGx0jyGsY0vc46g0C5Ky2ksWQp05VJqEVi28EfOOM15nqJZz+de59jsBOgeAsFQVJZ5OR9btKCoUIUlwSRhqJ0BAEAQG5dHzVBc6H1UgNtvNx//XvC24ZafeVylrbzZugvV/gmXICg5nDoGkWc9vOuvrvIc4X8CB4K2to5aSR8/wBN19dfVJLcnh5bDoVvKoIAgCAIAgCAICIOVSgfT10dbFdnO5rg8ejNHYX3as08bFVd5BwqKa4+57zk3cRuLSVtU25dmH+V/nH0O2yRyrgrYwLtZUgfKQk2JO17N7fcumjXjUXaed0noqrZTb3w4P4fU/c3z4luaKxTIEyxrmzV00jDdhdmtOwtYAwEcDa/iqatLNNtH0/RVB0LSEJb8MX47fk+hIuyO4K9R8qlvZUsmAgCAs1dXHEwySvbGxutzyAB5rEpKKxZspUp1ZZKabfUiIcv8uelDo1MSKb03kEOmI0gWOkN26dJVVc3Wfox3HvNCaD5q9dX+vgur8nCLjPTBAEAQGVhdE6aVsTfSOk+q3a7yUoRzPA0XFdUabm+B0k9GKvEYaKP8VFmxG2prW6ZDfeALd4XQ46yqoLcVEKztLGdzP6ni/F7vXaTg1oAAAsBoAGwDYrg+cNtvFnqGAgCAIAgCAIAgNHllgYrKR8Itzg+UhJ2SN1d19I8Vpr0tZBostFXzs7mNThufc/tvPn8hzHekx7DbaHNcD7CCqPamfUejOPWn6o2smVVe6PmnVUxjIsQXaSNxdrPmtrr1GsMTijoqzjPWKnHHu+Nxp1qLA7KDlMxFosTC+3rR/4kLrV7VXUeenyZsZPFZl3P74mWzlVrdsVOfoyD+5S59U6kaXyVtOEpen2PJOVWtOqKnH0ZD/cjvqnUhHkraLfKXmvsYFXyj4k/QJGRD9mxvvdcrXK8qvidVLk5YQ3xb72/jA5yvxGeZ2dPLJKdhe4ut3X1LRKcpfUy2o21KgsKUVHuRiqJvCAIAgCA7LDqcUVK6okA5+QWY06xfst+89y6orVQzPeefr1HfXCow+lb/l/COp5JMDLY310oOfPdkV9fN3u5/wBJw/p4rpsqWCzviUnKe+UpxtYbo7X38F4L37CRF3nlAgCAIAgCAIAgCAICKeVTJQtca+Bt2P8Aylo9F2oS9x28dO3RWXlDB54+J7fk3pVSjzWq9q+ntXV4cOzuI2XAevCAIAgCAIAgCAIAgAQwdhk3k+Ix0mps3NGc1jtTAPTfx4LqpUsOlIob/SDqPU0NuOxtcexF3D6N+K1oYLtpIbF7tzL/AGnWsN1uBWYxdephwRCvWhom0zPbUlu7/suP5JnghaxrWMAaxgDWtGgNaBYAcLK2SSWCPns5ynJyk8W9rK1kiEAQBAEAQBAEAQBAUSxtc0tcA5rgWuaRcOB0EEbQsNY7GSjJxalF4NEKZe5Fvo3maEF1I86DpJgJ1Mdw3O8Dp11FzbOm8Vu9j6JoXTUbyOrqbKi/8u1dvWvFbN3HLlPQBAEAQBAEAQBAbHDsDqJtLGEMPpv6rPPb4XU40pS3HHXvqNH6nt6ltf67zrsPwSnpG89K4Oe3Tzjuy3gxu/2rqjSjTWLKKve17uWrprBPgvl/pGvdJUYnOKamaWwg3c46g39JIdg3D71DGVeWWO461Ghoyjrq7xlw+y+WS7k7gcVHAIIhq0vee1I/a4/DYrSlSVOOVHg76+qXlZ1angupdRs1sOMIAgCAIAgCAIAgPLoCkvCxiZwKXThMTOVlmeZjmlrgHNcCHNcAWuB1gg6wotp7GTgpRalHY0RVlfkJml01F1ma3U+t7N/Nn0hw196ra9rhth5HttF6fzJU7rY/4uD7+rv3dxwbRY2cDo0Fuo92rQVxd56ZzxWxmwhoqeTsz8271Jm28nA2K2KMXuZyTua1P6oYrri/gvuyam2PicNhznafYs6lmpaVpcU1+u8pGTs/7P63/SamRn+1KPb5FyPJmX0pIx3Zx+5ZVF9ZCWlqa3JmbBkvF+clc7gwBvvupKiuLOeel5v6Irx2/Y21PRUcAzsxgt6chue/ravBbVGETinc3Nfo4vuX4MbEMro2i0Q5x3rG4YPvKjK4S3G2houcttR4L1MPCsFrMQkEkriyAH8Y4WaBujbt7/aowpzrPF7jpub+10dDJTWMupfL4frYSxgFBTUkQigbYa3ONi+R3rOO0+wbFZ04xprCJ4e9ua93U1lV9y4LsRtW1IWzMcWRlYmCziYysrDwsmMCq6GAgCAIAgKHPATEyliY0tYAoORsjTbMGbEwNqg5m6NBmFLi3FQdQ3RtzEkxbioOobVbmM/FTvUdYbFQLDsTO9Y1hNUUafF6KCo0yNs/ZI3Q/wATt8Vqmoz3nfa3Na32Qezqe45WtydlbpjIlb9V/kdHtXNKi1uLqlpSEvr2PzRrvloj+cj+s0fArX0onVmp1ep+peZjE49O/eG/BZ1kjW7ak+BX+G597fILOtkR5pS6ikYjUv0Nc88GN+ATPNktTQhtaXj+S7DgtRIbv6vzpXEny0n3LKpye81yv6NNYR29xv8ADMCp4yHP+WePXtmA8G/G63QpxRWXGka9RYR6K7N/n9sDpGYiR3LozlS6JeZih3rOsIOgi/Hip3qSqEHQMqPFuKkqhrduZcWLcVNVDVK3M6HEgdqmpmmVFmbFUgqakaXBoyA5SNeB6gKJXWCwzKWJpMQr7LTKeB2UqWJoanESdq0OZ3QoowZKonaoORuUEWXSlRxJZS06QrGJJItOkWMSaRQZFjEzgWnzLDZNRLD6pRzE1TLL6xRczYqJjPkjOtjD3taouaNqU1ub8w2SMamMH0WrGdGWpve35l5tapaw1OiXW1ikpkXSLzKlSzGt0y+yVSxIOJcEiYkcCtsiziRaLrZCpYkWi62YpiRcS/FWEbVJSIOmmbKkxM71sjM550ToqGrzl0RlicFSngbNpW05izUjQsMnDecri0RXLNFlRkjQyxlaGjuTRbsokjwoC08LBJFlwWCaKCFgyY8zSos2RZhSxla2jojJGO6MrW0zapIoMZUMrJZkec2UyszmR6IysqLMZkXWRlbEmQckZUUZU0jTKSMyJq2I0SZeAUjWVtCGGX2hSIMrQwegLIMmnjN1JI1yaOnwiMrpgitrtHQx6lvRws9cLrIRgVVGCtco4m6FTA0tVhXBaZUzrhXNbNhpGxa3A6Y1kYj6IjYoOJsVRFh9MVjKTU0WXQFYwJqZbMJWMCWYtug4LGBJSLbqbgsZSWcoNJwWMpnWFJo1jIZ1p50MJkM61noo+CZDGtKxScFnKY1hWKfgs5SLmXGwcFnAi5FxsBWcCOYutpys4EXMvMpTuWcpFzRfjoSdikoGt1UZsGFncpqmapVza0mF22LbGmcs65uaamAW5RwOSc8TKCkawgFkBbdECsYElIsSUgOxYcSaqMxpMOG5QcDYqzMWTChuUXTNirmO/COCi6ZsVwY78I4LGrJq4LTsI4KOrJq4LRwg7ljVkucFBwk7ljVmecHn4JO5NWZ155+CTuTVjnB6MJO5NWY15UMJO5Z1Y5wVjCDuTVkecF1uEcFnVkXcF5mEcFLVkHcGRHhPBSVMg7gyY8LG5SVM1uuZUeHgbFJQNbqsyGUoCllNbmy+1gUsCGJUhgIAgCAIAgCA8sgPCwJgZxKTEFjAzmZ4YAmAzMpNOFjAznZ50YJlGdnnRQmUznY6KEyjOx0UJlGdnvRgmUxnZUKcLOAzs9EITAxmZUIwmBjMz0MCyMT2yGD1AEAQBAEB/9k='],
                ['name' => 'O+', 'img' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAOEAAADhCAMAAAAJbSJIAAAAllBMVEX////qHjDpGi3pAB3pACDqFyv3t7zpABnpDyb3s7f60NP5xcn1oqf+9PX+9/jwACL1MELpCSP0lJroAADxfoTxdX796ev6r7X+7vD83+H82t31naP4lp3xNUX96uv0aXP1cXvyYWztRVL5zM/pAA7uVF/rKzvzi5L2RFPvOkn5v8P1T1z3bnj4k5v8yMzyXmj2VWL1fIWZ5GJVAAAHWUlEQVR4nO2d6XriOgyGaycmYQt1TwkEyillCct0Ge7/5k4ayEJsk4XkWOHR+6/DtKOvtiVbljxPTwiCIAiCIAiCIAiCIAiCIAiCIAiCIAiCIAgCFedNtwVN87bXbUHDfI+edZvQLO6BcUe3EY0y5mTU021EkxxHhBgd3VY0iGcRQthStxkN8mH/Kvyj24zmmBiBQEL9qW5DmqJHSYj9rduShnD+2meFfKLblIZ4McllDMe6TWmGmXURSOjiMWP+nkUKifGQMf/NjAUSPtdtTQP0UgIJfcCIOPzDUgoJn+k2qHZe00P4iPGib10JJOxDt0V1s6DXCsnowTZuOzMjkJgD3TbVSo9nBRL6UMmajB+9rMRHCvpvwhwNsF91m1UfrkxgsDd9HF8jm6O/vuZhsjVzQyqQsB/dltXEkGRDYYT1ICf9T1shkNgn3bbVQkcxR8OV6Om2rgamB7mbCeGPEDCkoTCCkqFu++5mZt0QGAzil24D70YRCuNB9F3dFt5J5/YQtj9f4winQmEQW751O4mHJmEQW50b7uWNYCixzSmpD+VuJoXd4oRNrps5Yx11G1qV4XORSdrmOwzVoUmA73SbWg23yCK8SFzrNrYSp+IK2b6NQfG7uMDAn77rNrcChSJFjNG+9PDx1qFJQutCRv6GNAOlLTvuT4pGihj251/dRpdBnV5TY6/aFPjnJVdhCF/qNrs4U1Z+CAOM9sSMr/xjoRRz2ZKJ6pZ1pK2TWGkVnjGWuo0vwrSyvt9RbMNa/Ko+hKQVE/WuIQzgf6GnUO8bwgB7D3t349xOcheSuAB9m3H3EAbQEeCr0+G+aiy8kkj6uoUomVTczmQlMrBVDNv7l+FZogW0g683qkdggAFT4kdNQwhW4qyeVXiBv8Pb3uxqVQhxk1oheXFbIrR7qWOxy6YyEoFN1J8a/cwFWAdGr36BgbuB5FHn9fqZC4CChvO3iTEM1iKYbXgjk5T8bsOhJPwHpTP5BWF7IOfF25tuxk3DMEy7SsTkMOpQp+ohpLa12e4m3c5kMPY3ZvnZbIFoXBgoD/ecjVPOYjpZGWU1UqZPV8KnwmzGX7PJs/6q7ObHBFCl6SiqZ8yVbIbNjXLrEUKVpitfhsanfGO5ZuVmKgBnM5Ge7g1l5aFX8gbO1h4UX2W1F/zG6SenPlr4UdoLp95l3WlXqd2h610tpkkpifSgO+xTyaSzUlnP/nLBOFm9pDL2P6VKbnS/2uNIrE1Vjjrv1u9uhjKTd+M/9Ept83SX9a8ljsaMf+vTRXywopuX+JvG6V8L4yHKcaWan8+SJErZKv50m7Y7KX/qpQaRfb6ELJUSN3pDokShGTcaXPsU5sc+I9UxFD0ddVROXaMr/rP/IxKFyeMe/rUXsuLHBlLTNLJf3QimeSFKFPJoqNab6w/YIfqubiInX6HmhkxRIfWjz4TajE2svYxCze3tosLE0QjOw4qqnmeJ9gIKn7XmTiUKt9FnwuE/9qZekp0Dr1CMh4nCd2EMo72OF4whs0L+uSjs/nP+WtwEalboCbnSZJYK9zWb6JzQMwl7X/dDLtHOPX+1Fu/pNCt8Eg0i0UfZ6wxK408M5csKYyHy61YoXjvxaJPtZHxp0v0bjG57FIo96Ua8O8s83WLFh9kVa5FC8XI0aaIY+uk5bMVnWc9Wv/8BT6GYxaAkPgv27ESiGfvY8Am+9iiUJCXM5JzU883zOmWb5M5z+LtfVSkUm4p0P6MhKc+nNDnvODt/YxnGZpU6IIQFYmw7CJlfWkm9+flr8Y5At8Inyd3adTvTrDPppBNml1FnZkgS8c9fiz/N1N32LStft24Y5ZArEfm7Nkt3D1/2QbaQjbqdaXu90PIVan/+TN4nozqYD3+4/C8qFQJ4G0yaYaGGNJM7O2TndK5C3bm2J2WGxVwIiU5nJx4dchUC6N9zFbdPbLPtp2O1+2JLrhrzMlGU6L99kk/TUKPljyc9z3Vd7/i1tUzZb4JtT+OAk+quHEQjbV9dT0Ntw+KU2JbFVbdqzA5RfcxBFA3nPTFwR10f9XVfzISU7xwtDJDiL8evufoyBkzVkLoe407AvOxWpf+3EJpvZVIMaq+hDQH0rpuT87ZXNRikRqhjEwoNUC9jCwnu+wH2ztKwWqf6DUDsSNN06w77Brg+ttd6y70t7aVCAvX6Uw7hTJFlVmPct/fAFuGZdW3+FOwLUuVK1m4IhOZGE+rZvdkLMK0WInW0JthQp+iZ+d2jaB5gvzwQ7FDvCxqwutakrA93uFSwvdxXTLOZ++LwA2Afk8L5kpTFFBnAzRK0j0njHaTp39v6eKv+9xLnjZScqrb/Bav3NxdvaRf3OJTzE9htjJrZUl29fa3P8E8tfRl6dhrl9uRRtnmeAI/xtxgOVuzGSDLOF5/tCBA3mA0+2YjbmdYTSpk9YttdH1DC8A7c/ny89xk3IoJYsvp57QC5lKgJx519dyOOM69loQFBEARBEARBEARBEARBEARBEARBEARBEARBEPj8B6aCa769ibjxAAAAAElFTkSuQmCC'],
                ['name' => 'O-', 'img' => 'data:image/png;base64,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'],
                ['name' => 'AB+', 'img' => 'data:image/png;base64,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'],
                ['name' => 'AB-', 'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTTvwawY2Wn05R6ogVA4iIZxrwzRreYzLEDFA&s'],
            ];
        @endphp

        @foreach($groups as $g)
        <div class="col-6 col-md-3">
            <div class="p-3 rounded shadow-sm bg-white border" style="border-radius:12px;">
                <img src="{{ $g['img'] }}" width="50" class="mb-2">
                <h6 class="fw-bold text-danger">{{ $g['name'] }}</h6>
            </div>
        </div>
        @endforeach

    </div>
</div>



    {{-- Key Modules --}}
    <div id="modules" class="mb-5">
        <h3 class="section-title mb-3">Key Modules</h3>
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <div class="module-card p-3 text-center">
                    <div class="module-icon mx-auto mb-2"><i class="fa-solid fa-user-plus"></i></div>
                    <h6>Donor</h6>
                    <p class="small text-muted mb-2">Register, update eligibility, view donation history.</p>
                    <a href="#" class="link-soft small">Register</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="module-card p-3 text-center">
                    <div class="module-icon mx-auto mb-2"><i class="fa-solid fa-hand-holding-medical"></i></div>
                    <h6>Recipient</h6>
                    <p class="small text-muted mb-2">Request blood, track status, communicate with bank.</p>
                    <a href="#" class="link-soft small">Request Blood</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="module-card p-3 text-center">
                    <div class="module-icon mx-auto mb-2"><i class="fa-solid fa-hospital"></i></div>
                    <h6>Blood Bank</h6>
                    <p class="small text-muted mb-2">Manage stock, update units, verify requests.</p>
                    <a href="#" class="link-soft small">Manage Inventory</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="module-card p-3 text-center">
                    <div class="module-icon mx-auto mb-2"><i class="fa-solid fa-user-shield"></i></div>
                    <h6>Admin</h6>
                    <p class="small text-muted mb-2">Approve users, audit logs, monitor system.</p>
                    <a href="#" class="link-soft small">Admin Panel</a>
                </div>
            </div>
        </div>
    </div>

    {{-- How It Works --}}
    <div id="how" class="mb-5">
        <h3 class="section-title mb-3">How It Works</h3>
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <div class="step-card p-3 text-center">
                    <div class="step-icon mx-auto mb-2"><i class="fa-solid fa-user-check"></i></div>
                    <h6>1. Register</h6>
                    <p class="small text-muted">Create donor or recipient account with verified details.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="step-card p-3 text-center">
                    <div class="step-icon mx-auto mb-2"><i class="fa-solid fa-magnifying-glass-location"></i></div>
                    <h6>2. Search</h6>
                    <p class="small text-muted">Find available blood by group and location.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="step-card p-3 text-center">
                    <div class="step-icon mx-auto mb-2"><i class="fa-solid fa-file-medical"></i></div>
                    <h6>3. Request</h6>
                    <p class="small text-muted">Submit an emergency request to the nearest bank.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="step-card p-3 text-center">
                    <div class="step-icon mx-auto mb-2"><i class="fa-solid fa-hands-holding-circle"></i></div>
                    <h6>4. Fulfill</h6>
                    <p class="small text-muted">Bank verifies and fulfills the request, logs audit trail.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-5">
        <div class="col-md-3 col-6"><div class="stat-box"><div class="h2 mb-1" data-counter="250">0</div><div class="small">Registered Donors</div></div></div>
        <div class="col-md-3 col-6"><div class="stat-box"><div class="h2 mb-1" data-counter="366">0</div><div class="small">Requests Served</div></div></div>
        <div class="col-md-3 col-6"><div class="stat-box"><div class="h2 mb-1" data-counter="9">0</div><div class="small">Active Banks</div></div></div>
        <div class="col-md-3 col-6"><div class="stat-box"><div class="h2 mb-1" data-counter="8">0</div><div class="small">Blood Groups</div></div></div>
    </div>

    {{-- CTA --}}
    <div class="cta">
        <h4 class="mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>Need Blood Urgently?</h4>
        <p class="mb-3">Create a request now and let nearby blood banks respond quickly.</p>
        <a href="#" class="btn btn-light me-2"><i class="fa-solid fa-file-medical me-2"></i>Create Request</a>
        <a href="#" class="btn btn-outline-light"><i class="fa-solid fa-user-plus me-2"></i>Become a Donor</a>
    </div>

</div>
@endsection

@push('scripts')
<script>
// smooth anchor scroll
document.querySelectorAll('a[href^="#"]').forEach(a=>{
    a.addEventListener('click', e=>{
        const id = a.getAttribute('href').substring(1);
        const el = document.getElementById(id);
        if(el){ e.preventDefault(); el.scrollIntoView({behavior:'smooth', block:'start'}); }
    })
});

// simple counters
const counters = document.querySelectorAll('[data-counter]');
const opts = { threshold: 0.4 };
const obs = new IntersectionObserver((entries)=>{
    entries.forEach(entry=>{
        if(entry.isIntersecting){
            const el = entry.target;
            const target = +el.getAttribute('data-counter');
            let cur = 0;
            const step = Math.max(1, Math.round(target/60));
            const t = setInterval(()=>{
                cur += step;
                if(cur >= target){ cur = target; clearInterval(t); }
                el.textContent = cur;
            }, 20);
            obs.unobserve(el);
        }
    });
}, opts);
counters.forEach(c => obs.observe(c));
</script>
@endpush

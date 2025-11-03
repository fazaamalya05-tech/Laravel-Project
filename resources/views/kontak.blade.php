<body>
    @include('layouts.header')

    <div class="form-wrapper">
        <div class="form-container">
            <h3>Form Kontak</h3>
            <form action="{{ route('kontak.kirim') }}" method="GET">
                @csrf
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp" required>
                </div>

                <div class="form-group">
                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" rows="3" required></textarea>
                </div>

                <button type="submit">Kirim</button>
            </form>
        </div>
    </div>

    @include('layouts.footer')

    <style>
        .form-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 80vh; 
            padding: 1rem;
            margin-top: 30px; 
        }

       
        .form-container {
            background: #ffe0eb;
            width: 100%;
            max-width: 360px;
            border-radius: 14px;
            box-shadow: 0 6px 25px rgba(255, 105, 180, 0.25);
            padding: 1.7rem 1.5rem;
            animation: fadeIn 0.6s ease-in-out;
        }

        h3 {
            text-align: center;
            color: #c94f7c;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.3rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 0.9rem;
        }

        label {
            font-weight: 600;
            color: #513b46;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }

        input, textarea {
            border: 2px solid #f5bcd4;
            border-radius: 8px;
            padding: 0.45rem 0.6rem;
            font-size: 0.9rem;
            background-color: #fff;
            transition: all 0.3s ease;
            color: #333;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #e26fa7;
            box-shadow: 0 0 5px rgba(226, 111, 167, 0.4);
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            background-color: #f06292;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.6rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.4rem;
        }

        button:hover {
            background-color: #ec407a;
            transform: scale(1.02);
            box-shadow: 0 4px 10px rgba(236, 64, 122, 0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 576px) {
            .form-container {
                padding: 1.3rem 1rem;
            }
            h3 {
                font-size: 1.3rem;
            }
        }
    </style>
</body>

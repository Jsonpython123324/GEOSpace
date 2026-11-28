"""Create the promo's deterministic original electronic score (no third-party audio)."""

import math
import random
import wave
from array import array
from pathlib import Path


rate = 22_050
length = 40
randomizer = random.Random(617)
notes = [
    (73.42, 110.00, 146.83),  # D minor
    (65.41, 98.00, 130.81),  # C major
    (58.27, 87.31, 116.54),  # B-flat major
    (65.41, 98.00, 130.81),
]
cuts = (4, 9, 13, 19, 25, 31, 35)
samples = array("h")

for index in range(rate * length):
    t = index / rate
    chord = notes[int(t // 10) % len(notes)]
    pad = sum(math.sin(2 * math.pi * freq * t) + 0.18 * math.sin(4 * math.pi * freq * t) for freq in chord) / 3
    pad *= 0.13 * min(1, t / 1.4) * min(1, (length - t) / 1.3)

    beat_phase = t % 0.5
    kick = 0.31 * math.sin(2 * math.pi * (65 * beat_phase + 36 * beat_phase * beat_phase)) * math.exp(-17 * beat_phase)
    hat_phase = t % 0.25
    hat = 0.045 * (randomizer.random() * 2 - 1) * math.exp(-72 * hat_phase)
    pulse = 0.05 * math.sin(2 * math.pi * 220 * t) * max(0, math.sin(2 * math.pi * t))

    whoosh = 0.0
    for cut in cuts:
        distance = t - cut
        if -0.18 < distance < 0.14:
            envelope = 1 - abs(distance) / (0.18 if distance < 0 else 0.14)
            whoosh += 0.055 * envelope * (randomizer.random() * 2 - 1)

    value = max(-1, min(1, pad + kick + hat + pulse + whoosh))
    samples.append(int(value * 25000))

destination = Path(__file__).with_name("assets") / "score.wav"
destination.parent.mkdir(parents=True, exist_ok=True)
with wave.open(str(destination), "wb") as output:
    output.setnchannels(1)
    output.setsampwidth(2)
    output.setframerate(rate)
    output.writeframes(samples.tobytes())
print(destination)

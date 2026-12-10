type ServiceHeroImageProps = {
  src: string;
  alt: string;
  remote: boolean;
};

// eslint-disable-next-line @next/next/no-img-element
export default function ServiceHeroImage({ src, alt }: ServiceHeroImageProps) {
  return <img src={src} alt={alt} className="absolute inset-0 w-full h-full object-cover" />;
}
